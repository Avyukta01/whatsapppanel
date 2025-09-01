@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row justify-content-center mt-0">
        <div class="col-12 col-xxl-10">
            <div class="card shadow-sm border-0 overflow-hidden mt-4" style="margin-top: 5rem !important;">
                <div class="card-body p-0">
                    <div class="row g-0">
                        {{-- Sidebar --}}
                        <div class="col-12 col-md-4 border-end">
                            <div class="h-100 d-flex flex-column" style="max-height: 85vh;">
                                @include('chats.partials.sidebar')
                            </div>
                        </div>

                        {{-- Chat Area --}}
                        <div class="col-12 col-md-8 d-flex flex-column" style="height: 85vh;">
                            <div class="d-flex flex-column justify-content-center align-items-center h-100 text-muted p-4">
                                <div class="text-center">
                                    <div class="mb-3">
                                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="opacity-50">
                                            <path d="M12 2C6.477 2 2 6.477 2 12C2 17.523 6.477 22 12 22C17.523 22 22 17.523 22 12C22 6.477 17.523 2 12 2ZM12 20C7.589 20 4 16.411 4 12C4 7.589 7.589 4 12 4C16.411 4 20 7.589 20 12C20 16.411 16.411 20 12 20Z" fill="currentColor"/>
                                            <path d="M12 6C10.343 6 9 7.343 9 9C9 10.657 10.343 12 12 12C13.657 12 15 10.657 15 9C15 7.343 13.657 6 12 6Z" fill="currentColor"/>
                                            <path d="M12 14C9.33 14 4 15.453 4 18.18V19C4 19.552 4.448 20 5 20H19C19.552 20 20 19.552 20 19V18.18C20 15.453 14.67 14 12 14Z" fill="currentColor"/>
                                        </svg>
                                    </div>
                                    <h4 class="mb-2">Select a chat to start messaging</h4>
                                    <p class="mb-0">Your conversations will appear here</p>
                                </div>
                            </div>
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




