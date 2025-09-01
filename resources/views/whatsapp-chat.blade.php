<!-- resources/views/whatsapp-chat.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhatsApp Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .chat-container {
            height: 100vh;
            background-color: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
        }
        .contacts-list {
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid #e0e0e0;
            background-color: #fff;
        }
        .contact-item {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f2f5;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .contact-item:hover, .contact-item.active {
            background-color: #f5f5f5;
        }
        .contact-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #555;
            margin-right: 15px;
        }
        .contact-info {
            flex: 1;
        }
        .contact-name {
            font-weight: 500;
            margin-bottom: 5px;
        }
        .contact-lastmsg {
            font-size: 13px;
            color: #707070;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .contact-time {
            font-size: 12px;
            color: #707070;
        }
        .chat-header {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            background-color: #f0f2f5;
        }
        .chat-messages {
            height: calc(100vh - 150px);
            overflow-y: auto;
            padding: 20px;
            background-color: #ece5dd;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23aaaaaa' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        .message {
            max-width: 70%;
            margin-bottom: 15px;
            clear: both;
        }
        .message-incoming {
            float: left;
        }
        .message-outgoing {
            float: right;
        }
        .message-bubble {
            padding: 10px 15px;
            border-radius: 15px;
            position: relative;
        }
        .incoming .message-bubble {
            background-color: #fff;
            border-top-left-radius: 5px;
        }
        .outgoing .message-bubble {
            background-color: #dcf8c6;
            border-top-right-radius: 5px;
        }
        .message-time {
            font-size: 11px;
            color: #8696a0;
            text-align: right;
            margin-top: 5px;
        }
        .chat-input {
            padding: 15px;
            background-color: #f0f2f5;
            border-top: 1px solid #e0e0e0;
        }
        .search-box {
            padding: 10px 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        .avatar-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #25d366;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Contacts List -->
            <div class="col-md-4 p-0 contacts-list">
                <div class="search-box">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-light border-0" placeholder="Search chats...">
                    </div>
                </div>
                
                <div class="contacts-container">
                    @foreach($contacts as $contact)
                    <div class="contact-item d-flex align-items-center {{ isset($currentContact) && $currentContact->id == $contact->id ? 'active' : '' }}" 
                         onclick="location.href='{{ route('whatsapp.chat.show', $contact->contact_id) }}'">
                        <div class="avatar-icon">
                            {{ strtoupper(substr($contact->notify ?: '?', 0, 1)) }}
                        </div>
                        <div class="contact-info">
                            <div class="contact-name">{{ $contact->notify ?: 'Unknown' }}</div>
                            <div class="contact-lastmsg">{{ $contact->verified_name ?: $contact->contact_id }}</div>
                        </div>
                        <div class="contact-time">
                            {{ \Carbon\Carbon::parse($contact->updated_at)->format('H:i') }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Chat Window -->
            <div class="col-md-8 p-0">
                @if(isset($currentContact))
                <div class="chat-header d-flex align-items-center">
                    <div class="avatar-icon me-3">
                        {{ strtoupper(substr($currentContact->notify ?: '?', 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="mb-0">{{ $currentContact->notify ?: 'Unknown' }}</h6>
                        <small class="text-muted">
                            {{ $currentContact->verified_name ?: $currentContact->contact_id }}
                        </small>
                    </div>
                </div>
                
                <div class="chat-messages" id="chatMessages">
                    <!-- Sample messages - in a real app, these would come from the database -->
                    <div class="message message-incoming incoming">
                        <div class="message-bubble">
                            Hello
                            <div class="message-time">13:05</div>
                        </div>
                    </div>
                    
                    <div class="message message-incoming incoming">
                        <div class="message-bubble">
                            Hello
                            <div class="message-time">14:18</div>
                        </div>
                    </div>
                    
                    <div class="message message-outgoing outgoing">
                        <div class="message-bubble">
                            Hi there! How can I help you?
                            <div class="message-time">14:20 ✓✓</div>
                        </div>
                    </div>
                    
                    <div class="message message-incoming incoming">
                        <div class="message-bubble">
                            I need information about your services
                            <div class="message-time">14:22</div>
                        </div>
                    </div>
                    
                    <div class="message message-outgoing outgoing">
                        <div class="message-bubble">
                            Sure, I'd be happy to help. What specifically are you looking for?
                            <div class="message-time">14:23 ✓✓</div>
                        </div>
                    </div>
                </div>
                
                <div class="chat-input">
                    <form id="messageForm">
                        @csrf
                        <input type="hidden" name="contact_id" value="{{ $currentContact->contact_id }}">
                        <div class="input-group">
                            <button class="btn btn-light" type="button"><i class="fas fa-paperclip"></i></button>
                            <input type="text" name="message" class="form-control" placeholder="Type your message here">
                            <button class="btn btn-light" type="button"><i class="fas fa-smile"></i></button>
                            <button class="btn btn-success" type="submit"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </form>
                </div>
                @else
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="text-center">
                        <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Select a contact to start chatting</h4>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Scroll to bottom of chat messages
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
            
            // Handle message form submission
            const messageForm = document.getElementById('messageForm');
            if (messageForm) {
                messageForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const message = formData.get('message');
                    
                    if (message.trim() !== '') {
                        // In a real app, you would send this via AJAX to your backend
                        const chatMessages = document.getElementById('chatMessages');
                        
                        // Create new message element
                        const newMessage = document.createElement('div');
                        newMessage.className = 'message message-outgoing outgoing';
                        newMessage.innerHTML = `
                            <div class="message-bubble">
                                ${message}
                                <div class="message-time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})} ✓✓</div>
                            </div>
                        `;
                        
                        chatMessages.appendChild(newMessage);
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                        
                        // Clear input
                        this.querySelector('input[name="message"]').value = '';
                    }
                });
            }
        });
    </script>
</body>
</html>