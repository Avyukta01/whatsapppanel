<?php
// app/Http/Controllers/WhatsAppWebhookController.php

namespace App\Http\Controllers;

use App\Models\WhatsAppMessage;
use App\Models\WhatsAppContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class WhatsAppWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        Log::info('WhatsApp Webhook received', [
            'payload' => $request->all(),
            'ip' => $request->ip(),
            'headers' => $request->headers->all()
        ]);

        // Validate the webhook payload
        $validator = Validator::make($request->all(), [
            'instance_id' => 'required|string',
            'data' => 'required|array',
            'data.event' => 'required|string',
            'data.data' => 'required'
        ]);

        if ($validator->fails()) {
            Log::warning('WhatsApp webhook validation failed', [
                'errors' => $validator->errors()->toArray(),
                'payload' => $request->all()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Invalid webhook payload',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $instanceId = $request->input('instance_id');
            $eventType = $request->input('data.event');
            $eventData = $request->input('data.data');

            // Process different event types
            switch ($eventType) {
                case 'messages.update':
                    $this->processMessageUpdate($instanceId, $eventData);
                    break;
                
                case 'messages.upsert':
                    $this->processMessageUpsert($instanceId, $eventData);
                    break;
                
                case 'contacts.update':
                    $this->processContactUpdate($instanceId, $eventData);
                    break;
                
                default:
                    Log::warning('Unknown WhatsApp event type', [
                        'event_type' => $eventType,
                        'instance_id' => $instanceId
                    ]);
                    break;
            }

            Log::info('WhatsApp webhook processed successfully', [
                'instance_id' => $instanceId,
                'event_type' => $eventType
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Webhook processed successfully'
            ], 200);

        } catch (\Exception $e) {
            Log::error('WhatsApp webhook processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'payload' => $request->all()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    protected function processMessageUpdate($instanceId, $eventData)
    {
        foreach ($eventData as $update) {
            $keyData = $update['key'] ?? [];
            $updateData = $update['update'] ?? [];

            WhatsAppMessage::create([
                'instance_id' => $instanceId,
                'event_type' => 'messages.update',
                'message_id' => $keyData['id'] ?? null,
                'remote_jid' => $keyData['remoteJid'] ?? null,
                'from_me' => $keyData['fromMe'] ?? false,
                'status' => $updateData['status'] ?? null,
                'key_data' => $keyData,
                'update_data' => $updateData
            ]);

            Log::info('Message update processed', [
                'message_id' => $keyData['id'] ?? null,
                'status' => $updateData['status'] ?? null
            ]);
        }
    }

    protected function processMessageUpsert($instanceId, $eventData)
    {
        $messages = $eventData['messages'] ?? [];
        $type = $eventData['type'] ?? 'unknown';

        foreach ($messages as $message) {
            $keyData = $message['key'] ?? [];
            $messageData = $message['message'] ?? [];
            
            // Determine message type and content
            $messageType = $this->getMessageType($messageData);
            $messageContent = $this->getMessageContent($messageData, $messageType);

            WhatsAppMessage::create([
                'instance_id' => $instanceId,
                'event_type' => 'messages.upsert',
                'message_id' => $keyData['id'] ?? null,
                'remote_jid' => $keyData['remoteJid'] ?? null,
                'from_me' => $keyData['fromMe'] ?? false,
                'message_timestamp' => $message['messageTimestamp'] ?? null,
                'push_name' => $message['pushName'] ?? null,
                'broadcast' => $message['broadcast'] ?? false,
                'status' => $message['status'] ?? null,
                'message_content' => $messageContent,
                'message_type' => $messageType,
                'key_data' => $keyData,
                'message_data' => $messageData,
                'context_info' => $message['messageContextInfo'] ?? null
            ]);

            Log::info('Message upsert processed', [
                'message_id' => $keyData['id'] ?? null,
                'message_type' => $messageType,
                'from_me' => $keyData['fromMe'] ?? false
            ]);
        }
    }

    protected function processContactUpdate($instanceId, $eventData)
    {
        foreach ($eventData as $contact) {
            WhatsAppContact::updateOrCreate(
                [
                    'instance_id' => $instanceId,
                    'contact_id' => $contact['id']
                ],
                [
                    'notify' => $contact['notify'] ?? null,
                    'verified_name' => $contact['verifiedName'] ?? null
                ]
            );

            Log::info('Contact update processed', [
                'contact_id' => $contact['id'],
                'verified_name' => $contact['verifiedName'] ?? null
            ]);
        }
    }

    protected function getMessageType($messageData)
    {
        if (isset($messageData['conversation'])) return 'text';
        if (isset($messageData['imageMessage'])) return 'image';
        if (isset($messageData['videoMessage'])) return 'video';
        if (isset($messageData['audioMessage'])) return 'audio';
        if (isset($messageData['documentMessage'])) return 'document';
        return 'unknown';
    }

    protected function getMessageContent($messageData, $messageType)
    {
        switch ($messageType) {
            case 'text':
                return $messageData['conversation'] ?? null;
            case 'image':
                return $messageData['imageMessage']['url'] ?? null;
            case 'video':
                return $messageData['videoMessage']['url'] ?? null;
            case 'audio':
                return $messageData['audioMessage']['url'] ?? null;
            case 'document':
                return $messageData['documentMessage']['url'] ?? null;
            default:
                return null;
        }
    }

    // Optional: Add webhook signature verification
    protected function verifySignature(Request $request)
    {
        $signature = $request->header('X-Hub-Signature');
        $payload = $request->getContent();
        $secret = config('services.whatsapp.webhook_secret');

        if ($signature && $secret) {
            $expectedSignature = 'sha1=' . hash_hmac('sha1', $payload, $secret);
            return hash_equals($signature, $expectedSignature);
        }

        return true; // Skip verification if no secret configured
    }
}