<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Kantin.ONE') - Kantin.ONE</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
        
        @if (session('success'))
            <meta name="flash-success" content="{{ session('success') }}">
        @endif
        @if (session('error'))
            <meta name="flash-error" content="{{ session('error') }}">
        @endif
        @if (auth()->check())
            <meta name="user-role" content="{{ auth()->user()->role }}">
        @endif
    </head>
    <body>
        @yield('content')
        @stack('scripts')
    </body>
</html>