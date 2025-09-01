<div class="d-flex flex-column h-100">
    {{-- Fixed Header --}}
    <div class="flex-shrink-0">
        {{-- Header --}}
        <!-- <div class="d-flex justify-content-between align-items-center px-3 pt-2">
            <h5 class="fw-bold mb-0 text-dark">
                Chats <span class="badge bg-primary rounded-pill">{{ $contacts->count() }}</span>
            </h5>
        </div> -->

        {{-- Search --}}
        <div class="px-3 py-3">
            <div class="input-group shadow-sm rounded">
                <input type="text" class="form-control border-0" placeholder="Search chats...">
                <span class="input-group-text bg-white border-0">
                    <i class="bi bi-search"></i>
                </span>
            </div>
        </div>
    </div>

    {{-- Scrollable Chat List --}}
    <div class="flex-grow-1 overflow-auto px-2" style="height: 0; min-height: 0;">
        @foreach($contacts as $c)
            @continue(!str_contains($c->contact_id, '@s.whatsapp.net'))
            @php
                $displayName = $c->notify;
                if (empty($displayName)) {
                    $contactId = explode('@', $c->contact_id)[0];
                    $displayName = strlen($contactId) > 5 
                        ? '*****' . substr($contactId, 5) 
                        : str_repeat('*', strlen($contactId));
                    $displayName = $displayName ?: 'Unknown';
                }
            @endphp

            <a href="{{ route('chats.show', $c->contact_id) }}" 
               class="d-flex align-items-center py-3 px-2 mb-1 rounded-3 text-decoration-none"
               style="color:#1E1B4B; transition:background 0.2s;"
               onmouseover="this.style.background='#F9FAFB'" 
               onmouseout="this.style.background='transparent'">
                
                {{-- Avatar --}}
                <div class="rounded-circle d-flex justify-content-center align-items-center me-5"
                     style="width:45px; height:45px; background:linear-gradient(135deg,#10B981,#06B6D4); color:white; font-weight:bold; font-size:1.1rem;">
                    {{ strtoupper(substr($displayName, 0, 1)) }}
                </div>
                
                {{-- Contact Info --}}
                <div class="flex-grow-1 pe-2 ms-3" style="margin-left: 1.5rem !important;">
                    <div class="fw-semibold text-truncate" style="max-width: 220px;">{{ $displayName }}</div>
                    <small class="text-muted text-truncate d-block" style="max-width: 220px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        @php
                            $message = $c->lastMessage->message_content ?? '';
                            echo strlen($message) > 15 ? substr($message, 0, 15) . '...' : $message;
                        @endphp
                    </small>
                </div>
                
                {{-- Time --}}
                <small class="text-muted ms-2">
                    {{ $c->lastMessage?->message_timestamp ? \Carbon\Carbon::createFromTimestamp($c->lastMessage->message_timestamp)->diffForHumans() : '' }}
                </small>
            </a>
        @endforeach
    </div>

    <!-- {{-- Pagination --}}
    <div class="flex-shrink-0 p-3 border-top d-flex justify-content-center">
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><a class="page-link rounded-circle">&lt;</a></li>
                <li class="page-item active"><a class="page-link rounded-circle">1</a></li>
                <li class="page-item"><a class="page-link rounded-circle">2</a></li>
                <li class="page-item"><a class="page-link rounded-circle">3</a></li>
                <li class="page-item"><a class="page-link rounded-circle">&gt;</a></li>
            </ul>
        </nav>
    </div> -->
</div>
