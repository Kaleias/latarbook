<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Room;
use App\Models\Booking;
use App\Models\BookingRequest;
use Carbon\Carbon;

class ApiChatController extends Controller
{
    public function chat(Request $request)
    {
        // OVERDRIVE: Allow 120 seconds for the 685B model to wake up and process
        set_time_limit(120); 
        
        $request->validate(['message' => 'required|string']);
        $apiKey = env('FEATHERLESS_API_KEY');
        if (!$apiKey) return response()->json(['reply' => 'System Error: API Key missing.']);

        try {
            $user = auth()->user();
            $role = $user ? $user->role : 'Guest';
            $userName = $user ? $user->name : 'Guest';
            
            $rooms = Room::select('id', 'name', 'status')->get();
            $roomContext = $rooms->map(fn($r) => "ID: {$r->id}, Name: {$r->name}, Status: {$r->status}")->implode(' | ');

            // Simplified prompt to save tokens
            $systemPrompt = "You are the LATARSMART PA AI Agent. You are talking to {$userName} (Role: {$role}).
            CURRENT DATE: " . now()->format('d/m/Y (l)') . ".
            
            RULES:
            1. Use your tools to book or request rooms. Do not just talk about it, EXECUTE it.
            2. Admin can book directly. Staff can only request rooms.
            3. Never output code or mention SQL.
            4. Keep answers to 1-2 sentences.
            5. DATE LOGIC: The user speaks in natural language. You must convert their intent into exact dates and times. 
               - If they say a relative day (e.g., 'tomorrow', 'next Monday', 'in 3 days'), use the CURRENT DATE to calculate the exact date.
               - If they say a time range (e.g., '9 to 11', '2pm till 4'), assume it is on the same day and use standard 24-hour format for the end time.
               - ALWAYS format the final output as 'Y-m-d H:i:s' (e.g., 2026-11-20 09:00:00).";

            $history = session()->get('chat_history', []);
            $history[] = ['role' => 'user', 'content' => $request->message];
            if (count($history) > 6) $history = array_slice($history, -6);

            $tools = $this->getToolsForRole($role);
            $messages = array_merge([['role' => 'system', 'content' => $systemPrompt]], $history);

            // --- FIRST API CALL ---
            $response = $this->callApi($apiKey, $messages, $tools);

            if ($response->failed()) {
                Log::error('AI API Error 1: ' . $response->body());
                return response()->json(['reply' => 'I am having trouble connecting. Please try again.']);
            }

            $responseData = $response->json();
            $message = $responseData['choices'][0]['message'] ?? null;

            if (!$message) {
                Log::error('AI returned unexpected JSON: ' . json_encode($responseData));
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
                        $reply = "❌ Action failed: " . $toolResult['error'];
                    } elseif (isset($toolResult['success'])) {
                        $reply = "✅ " . $toolResult['success'];
                    } else {
                        $reply = "Action processed.";
                    }
                } 
                // If the tool is 'check_availability', we give the JSON to the AI to format.
                else {
                    $messages[] = $message; 
                    $messages[] = [
                        'role' => 'tool',
                        'tool_call_id' => $toolCall['id'],
                        'name' => $functionName,
                        'content' => json_encode($toolResult)
                    ];
                    
                    // Add strict prompt so the AI formats it nicely
                    $messages[] = [
                        'role' => 'system',
                        'content' => 'Format the room data above into a friendly, easy-to-read sentence for the user. Do not output raw JSON. Example: "Rooms 1 and 3 are available."'
                    ];

                    $finalResponse = $this->callApi($apiKey, $messages, $tools);
                    
                    if ($finalResponse->failed()) {
                        $reply = "Here are the rooms: " . json_encode($toolResult);
                    } else {
                        $finalData = $finalResponse->json();
                        $reply = $finalData['choices'][0]['message']['content'] ?? 'Here are the rooms.';
                    }
                }

            } else {
                // Normal text reply
                $reply = $message['content'] ?? 'I am not sure how to respond to that.';
            }

            $history[] = ['role' => 'assistant', 'content' => $reply];
            session()->put('chat_history', $history);

            return response()->json(['reply' => $reply]);

        } catch (\Throwable $e) {
            Log::error('AI Chat Exception: ' . $e->getMessage());
            return response()->json(['reply' => 'I am experiencing a timeout. Please try again.']);
        }
    }

    private function callApi($apiKey, $messages, $tools)
    {
        return Http::withToken($apiKey)
            ->withoutVerifying() 
            ->timeout(110) // Wait up to 110 seconds for the monster truck
            ->post('https://api.featherless.ai/v1/chat/completions', [
                'model' => 'deepseek-ai/DeepSeek-V3.2',
                'messages' => $messages,
                'tools' => $tools,
                'tool_choice' => 'auto',
                'max_tokens' => 500, // Enough to generate a tool call
                'temperature' => 0.1, // Make it deterministic
            ]);
    }

    private function getToolsForRole($role)
    {
        $tools = [
            [
                'type' => 'function',
                'function' => [
                    'name' => 'check_availability',
                    'description' => 'Check the current status of all rooms',
                    'parameters' => ['type' => 'object', 'properties' => new \stdClass()]
                ]
            ]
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
                            'end_time' => ['type' => 'string', 'description' => 'Format: Y-m-d H:i:s. Example: 2026-11-20 11:00:00.']
                        ],
                        'required' => ['room_id', 'title', 'start_time', 'end_time']
                    ]
                ]
            ];
        } else if ($role === 'staff') {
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
                            'reason' => ['type' => 'string', 'description' => 'Reason for request']
                        ],
                        'required' => ['room_id', 'title', 'start_time', 'end_time', 'reason']
                    ]
                ]
            ];
        }

        return $tools;
    }

    private function executeTool($name, $args, $role)
    {
        try {
            if ($name === 'check_availability') {
                return Room::select('id', 'name', 'status')->get()->toArray();
            }

            if ($name === 'book_room' && $role === 'admin') {
                // Force parse (failsafe for weird AI date formats)
                $start = Carbon::parse($args['start_time'])->format('Y-m-d H:i:s');
                $end = Carbon::parse($args['end_time'])->format('Y-m-d H:i:s');

                $conflict = Booking::where('room_id', $args['room_id'])
                    ->where('status', '!=', 'cancelled')
                    ->where('start_time', '<', $end)
                    ->where('end_time', '>', $start)
                    ->exists();
                
                if ($conflict) return ['error' => 'Room is already booked at this time.'];

                $booking = Booking::create([
                    'room_id' => $args['room_id'],
                    'user_id' => auth()->id(),
                    'title' => $args['title'],
                    'start_time' => $start,
                    'end_time' => $end,
                    'attendees' => 5, 
                    'chairperson' => auth()->user()->name,
                    'booked_by' => auth()->user()->name,
                    'department' => 'hr', 
                    'status' => 'active'
                ]);
                return ['success' => 'Booking confirmed! ID: ' . $booking->id];
            }

            if ($name === 'request_room' && $role === 'staff') {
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
                    'status' => 'pending'
                ]);
                return ['success' => 'Request sent to Admin for approval!'];
            }

            return ['error' => 'Action not permitted for your role.'];
        } catch (\Exception $e) {
            Log::error('AI Tool Execution Error: ' . $e->getMessage());
            return ['error' => 'Failed to execute action. Please check your date format.'];
        }
    }
}