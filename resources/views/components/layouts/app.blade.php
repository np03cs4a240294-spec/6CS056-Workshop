@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrftoken" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <div class="flex min-h-screen flex-col">
        <x-navbar />

        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <x-alert />
            {{ $slot }}
        </main>

        <x-footer />
    </div>
</body>
</html>