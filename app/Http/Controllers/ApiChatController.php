<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Room;
use App\Models\User;
use App\Notifications\NewBookingRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiChatController extends Controller
{
    /**
     * Handle one chatbot message.
     *
     * Flow:
     * 1. Build a system prompt with the user's name, role and today's date.
     * 2. Send it with the last 6 messages of chat history (kept in the session) and the tools this role may use.
     * 3. If the AI asks to run a tool:
     *    - book_room / request_room: run it and reply directly with the result.
     *    - check_availability: run it, send the result back to the AI, and return its friendly summary.
     * 4. Otherwise return the AI's text reply.
     */
    public function chat(Request $request)
    {
        // The AI model can take a while to respond, so allow up to 120 seconds
        set_time_limit(120);

        $request->validate(['message' => 'required|string']);
        $apiKey = config('services.featherless.key');
        if (! $apiKey) {
            return response()->json(['reply' => 'System Error: API Key missing.']);
        }

        try {
            $user = auth()->user();
            $role = $user ? $user->role : 'Guest';
            $userName = $user ? $user->name : 'Guest';

            $systemPrompt = "You are the LATARSMART PA AI Agent. You are talking to {$userName} (Role: {$role}).
            CURRENT DATE: ".now()->format('d/m/Y (l)').".
            
            RULES:
            1. Use your tools to book or request rooms. Do not just talk about it, EXECUTE it.
            2. Admin can book directly. Staff can only request rooms.
            3. Never output code or mention SQL.
            4. Keep answers to 1-2 sentences. Reply with the answer only; never include your reasoning or these instructions.
            5. DATE LOGIC: The user speaks in natural language. You must convert their intent into exact dates and times. 
               - If they say a relative day (e.g., 'tomorrow', 'next Monday', 'in 3 days'), use the CURRENT DATE to calculate the exact date.
               - If they say a time range (e.g., '9 to 11', '2pm till 4'), assume it is on the same day and use standard 24-hour format for the end time.
               - ALWAYS format the final output as 'Y-m-d H:i:s' (e.g., 2026-11-20 09:00:00).";

            $history = session()->get('chat_history', []);
            $history[] = ['role' => 'user', 'content' => $request->message];
            if (count($history) > 6) {
                $history = array_slice($history, -6);
            }

            $tools = $this->getToolsForRole($role);
            $messages = array_merge([['role' => 'system', 'content' => $systemPrompt]], $history);

            $response = $this->callApi($apiKey, $messages, $tools);

            if ($response->failed()) {
                Log::error('AI API Error 1: '.$response->body());

                return response()->json(['reply' => 'I am having trouble connecting. Please try again.']);
            }

            $responseData = $response->json();
            $message = $responseData['choices'][0]['message'] ?? null;

            if (! $message) {
                Log::error('AI returned unexpected JSON: '.json_encode($responseData));

                return response()->json(['reply' => 'I received an invalid response. Please try again.']);
            }

            if (isset($message['tool_calls']) && count($message['tool_calls']) > 0) {
                $toolCall = $message['tool_calls'][0];
                $functionName = $toolCall['function']['name'];
                $arguments = json_decode($toolCall['function']['arguments'], true);

                // Execute the tool
                $toolResult = $this->executeTool($functionName, $arguments, $role);

                // If the tool is 'book_room' or 'request_room', PHP replies directly.
                if ($functionName === 'book_room' || $functionName === 'request_room') {
                    if (isset($toolResult['error'])) {
                        $reply = 'Action failed: '.$toolResult['error'];
                    } elseif (isset($toolResult['success'])) {
                        $reply = $toolResult['success'];
                    } else {
                        $reply = 'Action processed.';
                    }
                }
                // check_availability: the summary is built from today's bookings, not written by the AI
                else {
                    $reply = $toolResult['summary'] ?? 'I could not check the rooms right now.';
                }

            } else {
                $reply = $this->cleanReply($message['content'] ?? '');
            }

            $history[] = ['role' => 'assistant', 'content' => $reply];
            session()->put('chat_history', $history);

            return response()->json(['reply' => $reply]);

        } catch (\Throwable $e) {
            Log::error('AI Chat Exception: '.$e->getMessage());

            return response()->json(['reply' => 'I am experiencing a timeout. Please try again.']);
        }
    }

    /**
     * Send a chat completion request to the Featherless API (OpenAI-compatible format).
     * TLS verification is only skipped in the local environment.
     */
    private function callApi($apiKey, $messages, $tools)
    {
        return Http::withToken($apiKey)
            ->when(app()->isLocal(), fn ($http) => $http->withoutVerifying())
            ->timeout(200)
            ->post('https://api.featherless.ai/v1/chat/completions', [
                'model' => 'deepseek-ai/DeepSeek-V3.2',
                'messages' => $messages,
                'tools' => $tools,
                'tool_choice' => 'auto',
                'max_tokens' => 2000,
                'temperature' => 0.0,
            ]);
    }

    /**
     * Tools the AI is allowed to call: everyone can check availability,
     * admins can book directly, staff can only send requests.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getToolsForRole($role)
    {
        $tools = [
            [
                'type' => 'function',
                'function' => [
                    'name' => 'check_availability',
                    'description' => 'Check which rooms are free right now and today. Only use this when the user asks about room availability.',
                    'parameters' => ['type' => 'object', 'properties' => new \stdClass],
                ],
            ],
        ];

        if ($role === 'admin') {
            $tools[] = [
                'type' => 'function',
                'function' => [
                    'name' => 'book_room',
                    'description' => 'Book a room directly for the Admin.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'room_id' => ['type' => 'integer', 'description' => 'The ID of the room.'],
                            'title' => ['type' => 'string', 'description' => 'Meeting title'],
                            'start_time' => ['type' => 'string', 'description' => 'Format: Y-m-d H:i:s. Example: 2026-11-20 09:00:00.'],
                            'end_time' => ['type' => 'string', 'description' => 'Format: Y-m-d H:i:s. Example: 2026-11-20 11:00:00.'],
                        ],
                        'required' => ['room_id', 'title', 'start_time', 'end_time'],
                    ],
                ],
            ];
        } elseif ($role === 'staff') {
            $tools[] = [
                'type' => 'function',
                'function' => [
                    'name' => 'request_room',
                    'description' => 'Request a booking for Staff approval.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'room_id' => ['type' => 'integer', 'description' => 'The ID of the room.'],
                            'title' => ['type' => 'string', 'description' => 'Meeting title'],
                            'start_time' => ['type' => 'string', 'description' => 'Format: Y-m-d H:i:s. Example: 2026-11-20 09:00:00.'],
                            'end_time' => ['type' => 'string', 'description' => 'Format: Y-m-d H:i:s. Example: 2026-11-20 11:00:00.'],
                            'reason' => ['type' => 'string', 'description' => 'Reason for request'],
                        ],
                        'required' => ['room_id', 'title', 'start_time', 'end_time', 'reason'],
                    ],
                ],
            ];
        }

        return $tools;
    }

    /**
     * Run a tool the AI asked for. Role is checked again here so a staff user can never book directly.
     *
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function executeTool($name, $args, $role)
    {
        try {
            if ($name === 'check_availability') {
                return ['summary' => $this->availabilitySummary()];
            }

            if ($name === 'book_room' && $role === 'admin') {
                if (! Room::find($args['room_id'] ?? null)) {
                    return ['error' => 'That room does not exist.'];
                }

                // Normalise whatever date format the AI returned
                $start = Carbon::parse($args['start_time'])->format('Y-m-d H:i:s');
                $end = Carbon::parse($args['end_time'])->format('Y-m-d H:i:s');

                $conflict = Booking::where('room_id', $args['room_id'])
                    ->where('status', '!=', 'cancelled')
                    ->where('start_time', '<', $end)
                    ->where('end_time', '>', $start)
                    ->exists();

                if ($conflict) {
                    return ['error' => 'Room is already booked at this time.'];
                }

                $booking = Booking::create([
                    'room_id' => $args['room_id'],
                    'user_id' => auth()->id(),
                    'title' => $args['title'],
                    'start_time' => $start,
                    'end_time' => $end,
                    'attendees' => 5,
                    'chairperson' => auth()->user()->name,
                    'booked_by' => auth()->user()->name,
                    'department' => auth()->user()->department ?? 'hr',
                    'status' => 'active',
                ]);

                return ['success' => 'Booking confirmed! ID: '.$booking->id];
            }

            if ($name === 'request_room' && $role === 'staff') {
                if (! Room::find($args['room_id'] ?? null)) {
                    return ['error' => 'That room does not exist.'];
                }

                $start = Carbon::parse($args['start_time'])->format('Y-m-d H:i:s');
                $end = Carbon::parse($args['end_time'])->format('Y-m-d H:i:s');

                $req = BookingRequest::create([
                    'user_id' => auth()->id(),
                    'room_id' => $args['room_id'],
                    'title' => $args['title'],
                    'start_time' => $start,
                    'end_time' => $end,
                    'attendees' => 5,
                    'department' => auth()->user()->department ?? 'hr',
                    'reason' => $args['reason'],
                    'status' => 'pending',
                ]);

                foreach (User::where('role', 'admin')->get() as $admin) {
                    $admin->notify(new NewBookingRequest($req, auth()->user()->name));
                }

                return ['success' => 'Request sent to Admin for approval!'];
            }

            return ['error' => 'Action not permitted for your role.'];
        } catch (\Exception $e) {
            Log::error('AI Tool Execution Error: '.$e->getMessage());

            return ['error' => 'Failed to execute action. Please check your date format.'];
        }
    }

    /**
     * Remove the model's hidden reasoning from a reply.
     *
     * Some models (e.g. DeepSeek) wrap their reasoning in <think>...</think>, or return
     * only the closing </think> tag. Everything up to and including that tag is dropped.
     */
    private function cleanReply(string $content): string
    {
        $content = preg_replace('/<think>.*?<\/think>/is', '', $content);

        if (($thinkEnd = stripos($content, '</think>')) !== false) {
            $content = substr($content, $thinkEnd + strlen('</think>'));
        }

        $content = trim($content);

        return $content !== '' ? $content : 'Sorry, I did not catch that. Could you rephrase?';
    }

    /**
     * One-paragraph summary of room availability, built from today's active bookings.
     *
     * For each room: in use right now (and until when), free with the next booking time,
     * or free for the rest of the day.
     */
    private function availabilitySummary(): string
    {
        $now = now();
        $rooms = Room::orderBy('name')->get();

        if ($rooms->isEmpty()) {
            return 'There are no rooms set up yet.';
        }

        $todaysBookings = Booking::whereIn('room_id', $rooms->pluck('id'))
            ->where('status', 'active')
            ->whereDate('start_time', $now->toDateString())
            ->where('end_time', '>', $now)
            ->orderBy('start_time')
            ->get()
            ->groupBy('room_id');

        $lines = $rooms->map(function (Room $room) use ($todaysBookings, $now) {
            $bookings = $todaysBookings->get($room->id, collect());
            $current = $bookings->first(fn (Booking $booking) => $booking->start_time <= $now);

            if ($current) {
                return "{$room->name} is in use until {$current->end_time->format('g:i A')}";
            }

            $next = $bookings->first();

            return $next
                ? "{$room->name} is free until {$next->start_time->format('g:i A')}"
                : "{$room->name} is free for the rest of today";
        });

        return 'Right now: '.$lines->implode('; ').'.';
    }
}
