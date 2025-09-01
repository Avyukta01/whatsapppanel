<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppContact;
use App\Models\WhatsAppMessage;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $contacts = WhatsAppContact::with('lastMessage')
            ->orderBy('created_at', 'desc')
            ->get();
    
        return view('chats.index', compact('contacts'));
    }
    
    public function show($contactId)
    {
        // Get the contact
        $contact = WhatsAppContact::where('contact_id', $contactId)->firstOrFail();
        
        // Get messages for this contact
        $messages = WhatsAppMessage::where('remote_jid', $contactId)
            ->orderBy('message_timestamp', 'asc')
            ->get();
            
        // Get all contacts for the sidebar
        $contacts = WhatsAppContact::with('lastMessage')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('chats.show', compact('contact', 'messages', 'contacts'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'number' => 'required|string',
            'message' => 'required|string',
        ]);

        $apiUrl = 'https://wa.clouddialer.in/api/send';
        
        // Extract number before @ from the contact ID
        $number = explode('@', $request->number)[0];
        
        $data = [
            'number' => $number,
            'type' => 'text',
            'message' => $request->message,
            'instance_id' => '68A2C9470404B',
            'access_token' => '687b3d6dd5dfb'
        ];

        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->post($apiUrl, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => $data,
                'verify' => false // Only use in development
            ]);

            $responseData = json_decode($response->getBody(), true);
            
            // Save the sent message to database
            if ($response->getStatusCode() === 200) {
                $message = new WhatsAppMessage();
                $message->remote_jid = $request->number;
                $message->from_me = 1;
                $message->message_content = $request->message;
                $message->message_timestamp = now()->timestamp;
                $message->save();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Message sent successfully',
                    'data' => $responseData
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message',
                'data' => $responseData
            ], $response->getStatusCode());
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}