<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Room;
use App\Models\Booking;
use App\Models\BookingRequest;
use Carbon\Carbon;

class ApiChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string']);
        $apiKey = env('FEATHERLESS_API_KEY');
        if (!$apiKey) return response()->json(['reply' => 'API Key missing.']);

        $user = auth()->user();
        $role = $user ? $user->role : 'Guest';
        $userName = $user ? $user->name : 'Guest';
        
        $rooms = Room::select('id', 'name', 'status')->get();
        $roomContext = $rooms->map(fn($r) => "ID: {$r->id}, Name: {$r->name}, Status: {$r->status}")->implode(' | ');

        // ADDED: Date Context & Format Rules
        $systemPrompt = "You are the LATARSMART PA AI Agent. You are talking to {$userName} (Role: {$role}).
        CURRENT DATE: " . now()->format('d/m/Y (l)') . ".
        
        DATE RULE: The user uses DD/MM/YYYY format.
        CURRENT ROOMS: {$roomContext}.
        RULES:
        1. You have tools to check availability, book rooms, or request rooms. USE THEM instead of talking.
        2. Admin can book directly. Staff can only request rooms.
        3. Never output code. Never mention SQL or databases. 
        4. Keep answers to 1-2 sentences.";

        // 1. Setup History
        $history = session()->get('chat_history', []);
        $history[] = ['role' => 'user', 'content' => $request->message];
        if (count($history) > 6) $history = array_slice($history, -6);

        // 2. Define Tools based on Role
        $tools = $this->getToolsForRole($role);

        // 3. First API Call
        $messages = array_merge([['role' => 'system', 'content' => $systemPrompt]], $history);
        $response = $this->callApi($apiKey, $messages, $tools);

        if ($response->failed()) {
            return response()->json(['reply' => 'API Error 1: ' . $response->body()]);
        }

        $responseData = $response->json();
        $message = $responseData['choices'][0]['message'];

        // 4. Did the AI want to use a Tool?
        if (isset($message['tool_calls']) && count($message['tool_calls']) > 0) {
            $toolCall = $message['tool_calls'][0];
            $functionName = $toolCall['function']['name'];
            $arguments = json_decode($toolCall['function']['arguments'], true);

            // Execute the tool
            $toolResult = $this->executeTool($functionName, $arguments, $role);

            // Append AI's tool request and the actual result to history
            $messages[] = $message; 
            $messages[] = [
                'role' => 'tool',
                'tool_call_id' => $toolCall['id'],
                'name' => $functionName,
                'content' => json_encode($toolResult)
            ];

            // 5. Second API Call (Give the result back to the AI so it can reply in English)
            $finalResponse = $this->callApi($apiKey, $messages, $tools);
            
            if ($finalResponse->failed()) {
                return response()->json(['reply' => 'API Error 2: ' . $finalResponse->body()]);
            }

            $finalData = $finalResponse->json();
            $reply = $finalData['choices'][0]['message']['content'] ?? 'Action completed.';
        } else {
            // Normal text reply
            $reply = $message['content'];
        }

        // 6. Save to Memory
        $history[] = ['role' => 'assistant', 'content' => $reply];
        session()->put('chat_history', $history);

        return response()->json(['reply' => $reply]);
    }

    private function callApi($apiKey, $messages, $tools)
    {
        return Http::withToken($apiKey)
            ->post('https://api.featherless.ai/v1/chat/completions', [
                'model' => 'Qwen/Qwen3.5-4B',
                'messages' => $messages,
                'tools' => $tools,
                'tool_choice' => 'auto'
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
                    'description' => 'Book a room directly for the Admin',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'room_id' => ['type' => 'integer', 'description' => 'The ID of the room'],
                            'title' => ['type' => 'string', 'description' => 'Meeting title'],
                            // ADDED: DD/MM/YYYY rules
                            'start_time' => ['type' => 'string', 'description' => 'Format: DD/MM/YYYY HH:MM:SS'],
                            'end_time' => ['type' => 'string', 'description' => 'Format: DD/MM/YYYY HH:MM:SS']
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
                    'description' => 'Request a booking for Staff approval',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'room_id' => ['type' => 'integer', 'description' => 'The ID of the room'],
                            'title' => ['type' => 'string', 'description' => 'Meeting title'],
                            // ADDED: DD/MM/YYYY rules
                            'start_time' => ['type' => 'string', 'description' => 'Format: DD/MM/YYYY HH:MM:SS'],
                            'end_time' => ['type' => 'string', 'description' => 'Format: DD/MM/YYYY HH:MM:SS'],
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
                // ADDED: Carbon parse to guarantee date format works
                $start = Carbon::parse($args['start_time']);
                $end = Carbon::parse($args['end_time']);

                // Check conflict first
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
                // ADDED: Carbon parse to guarantee date format works
                $start = Carbon::parse($args['start_time']);
                $end = Carbon::parse($args['end_time']);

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
            return ['error' => 'Failed to execute action: ' . $e->getMessage()];
        }
    }
}