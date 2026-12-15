<!DOCTYPE html>
<html lang="id" data-hotel-theme="grandmaster-signature">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — Grand Master Hotel Purwodadi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @livewireStyles
    @filamentStyles
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased bg-[#FAF7EE] text-[#1F262C] m-0 p-0">
    {{ $slot }}
    @livewireScripts
    @filamentScripts
</body>
</html>
