@extends('admin.app')

@section('styles')
    @parent
    <!-- Add any additional styles here -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* WhatsApp Chat Styles */
        .chat-container {
            width: 100%;
            height: calc(100vh - 60px);
            background-color: #fff;
            display: flex;
            overflow: hidden;
        }
        
        /* ... (include all the CSS styles from previous response here) ... */
    </style>
@endsection

@section('content')
    @yield('chat-content')
@endsection