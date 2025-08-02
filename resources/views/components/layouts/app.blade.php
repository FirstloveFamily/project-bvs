<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- <title>{{ config('app.name', 'Laravel') }}</title> --}}
    <title>Project Collection | ระบบโปรเจกต์</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-gray-50 min-h-screen">
    <header class="bg-white shadow py-4 mb-8">
        <div class="max-w-5xl mx-auto px-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-700">
                {{-- {{ config('app.name', 'Laravel') }} --}}
                IT Project Collection
            </h1>
            <nav>
                <a href="/" class="text-indigo-500 hover:underline font-medium">Home</a>
            </nav>
        </div>
    </header>
    <main class="max-w-5xl mx-auto px-4">
        {{ $slot }}
    </main>
    @livewireScripts
</body>

</html>
