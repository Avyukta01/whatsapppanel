@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 mt-0">
    <div class="row justify-content-center">
        <div class="col-12 col-xxl-10">
            <div class="card shadow-sm border-0 overflow-hidden mt-4" style="margin-top: 5rem !important;">
                <div class="card-body p-0">
                    <div class="row g-0">
                        {{-- Sidebar --}}
                        <div class="col-12 col-md-4 border-end">
                            <div class="h-100 d-flex flex-column" style="max-height: 85vh;">
                                @include('chats.partials.sidebar', ['contacts' => $contacts, 'contact' => $contact])
                            </div>
                        </div>

                        {{-- Chat Area --}}
                        <div class="col-12 col-md-8 d-flex flex-column" style="height: 85vh;">
                            {{-- Header --}}
                            <div class="border-bottom p-3 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <button class="btn btn-link d-md-none me-2" onclick="window.history.back()">←</button>
                                    <div>
                                        @php
                                            $name = $contact->notify ;
                                        @endphp
                                        <h2 class="mb-0">{{ $name }}</h2>
                                        <!-- <small class="text-muted">{{ $contact->contact_id }}</small> -->
                                    </div>
                                </div>
                                <span class="badge bg-success">11 HOURS LEFT TO REPLY</span>
                            </div>

                            {{-- Messages --}}
                            <div class="flex-grow-1 p-3" style="overflow-y: auto; background:#f8f9fa;">
                                @foreach($messages as $m)
                                    <div class="d-flex mb-2 {{ $m->from_me ? 'justify-content-end' : '' }}">
                                        <div class="p-2 rounded shadow-sm {{ $m->from_me ? 'bg-success text-white' : 'bg-white border' }}" 
                                             style="max-width:70%;">
                                          
                                            
                                            
                                                <p class="mb-1">{{ $m->message_content }}</p>
                                            <div class="text-end">
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::createFromTimestamp($m->message_timestamp)->format('H:i') }}
                                                    @if($m->from_me) ✅ @endif
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                          

                            {{-- Message Input --}}
                            <div class="border-top bg-white p-3">
                                <form id="messageForm" class="message-form">
                                    @csrf
                                    <input type="hidden" name="number" value="{{ $contact->contact_id }}">
                                    <div class="d-flex align-items-center" style="background: #f0f2f5; border-radius: 25px; padding: 5px 15px;">
                                        {{-- Emoji Button --}}
                                        <button type="button" class="btn btn-link text-muted p-2">
                                            <i class="far fa-smile" style="font-size: 1.25rem; color: #54656f;"></i>
                                        </button>
                                        
                                        {{-- Message Input --}}
                                        <input type="text" 
                                               name="message"
                                               id="messageInput"
                                               class="form-control border-0 bg-transparent py-2 px-2" 
                                               placeholder="Type a message..."
                                               autocomplete="off"
                                               style="box-shadow: none; border-radius: 20px;">
                                        
                                        {{-- Attachment Button --}}
                                        <button type="button" class="btn btn-link text-muted p-2 me-1">
                                            <i class="fas fa-paperclip" style="font-size: 1.25rem; color: #54656f;"></i>
                                        </button>
                                        
                                        {{-- Send Button --}}
                                        <button type="submit" class="btn btn-success rounded-circle d-flex align-items-center justify-content-center" 
                                                style="width: 36px; height: 36px; background-color: #00a884; border: none;"
                                                id="sendButton">
                                            <i class="fas fa-paper-plane text-white" style="font-size: 1rem;"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Add Font Awesome CSS -->
                            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
                            
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                            <script>
                                $(document).ready(function() {
                                    const messageForm = $('#messageForm');
                                    const messageInput = $('#messageInput');
                                    const sendButton = $('#sendButton');
                                    
                                    // Handle form submission
                                    messageForm.on('submit', function(e) {
                                        e.preventDefault();
                                        sendMessage();
                                    });
                                    
                                    // Handle Enter key press
                                    messageInput.on('keypress', function(e) {
                                        if (e.which === 13 && !e.shiftKey) {
                                            e.preventDefault();
                                            sendMessage();
                                        }
                                    });
                                    
                                    function sendMessage() {
                                        const message = messageInput.val().trim();
                                        if (!message) return;
                                        
                                        // Disable input and show loading
                                        messageInput.prop('disabled', true);
                                        sendButton.prop('disabled', true);
                                        sendButton.html('<i class="fas fa-spinner fa-spin"></i>');
                                        
                                        $.ajax({
                                            url: '{{ route("send.message") }}',
                                            method: 'POST',
                                            data: {
                                                _token: '{{ csrf_token() }}',
                                                number: '{{ $contact->contact_id }}',
                                                message: message
                                            },
                                            success: function(response) {
                                                if (response.success) {
                                                    // Clear input
                                                    messageInput.val('');
                                                    // Reload the page to show the new message
                                                    location.reload();
                                                } else {
                                                    alert('Failed to send message: ' + (response.message || 'Unknown error'));
                                                }
                                            },
                                            error: function(xhr) {
                                                const errorMsg = xhr.responseJSON?.message || 'Failed to send message';
                                                alert('Error: ' + errorMsg);
                                            },
                                            complete: function() {
                                                // Re-enable input and button
                                                messageInput.prop('disabled', false);
                                                sendButton.prop('disabled', false);
                                                sendButton.html('<i class="fas fa-paper-plane text-white"></i>');
                                                messageInput.focus();
                                            }
                                        });
                                    }
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 1rem;
        overflow: hidden;
    }
    
    .card-body {
        border-radius: inherit;
    }
    
    .border-end {
        border-right: 1px solid rgba(0, 0, 0, 0.08) !important;
    }
</style>
@endsection
