@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrftoken" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app">
        <x-navbar />

        <div class="main">
            <main class="container">
                <x-alert />
                {{ $slot }}
            </main>

            <x-footer />
        </div>
    </div>
</body>
</html>