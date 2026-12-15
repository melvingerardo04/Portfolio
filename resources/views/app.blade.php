<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile?->name ?? 'Portfolio' }} | {{ $profile?->headline ?? 'Developer' }}</title>
    <meta name="description" content="{{ $profile?->tagline }}">
    <meta property="og:title" content="{{ $profile?->name }} | {{ $profile?->headline }}">
    <meta property="og:description" content="{{ $profile?->tagline }}">
    <meta property="og:image" content="{{ $profile?->avatar_url }}">
    <link rel="icon" href="{{ $profile?->avatar_url }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>window.__PORTFOLIO__ = @json($portfolio);</script>
</head>
<body>
    <div id="app"></div>
    <noscript>
        <p style="padding:2rem;font-family:sans-serif">Please enable JavaScript to view this portfolio.</p>
    </noscript>
</body>
</html>
