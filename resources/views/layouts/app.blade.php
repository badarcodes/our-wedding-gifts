<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') — {{ config('app.name', 'Our Wedding Gifts') }}@else{{ config('app.name', 'Our Wedding Gifts') }}@endif</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('logo.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('logo.ico') }}">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F5] text-[#26211E] antialiased selection:bg-[#9A7B56]/20 selection:text-[#26211E]">
    <div class="relative min-h-screen flex flex-col">
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -top-40 left-1/2 h-[30rem] w-[48rem] -translate-x-1/2 rounded-full bg-gradient-to-b from-[#EDE4D8]/60 to-transparent blur-3xl"></div>
        </div>

        <div class="relative flex-1 flex flex-col">
            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
