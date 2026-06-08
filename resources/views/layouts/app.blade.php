<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_desc', 'Find the best universities and academic programs in Cebu City. Get skill-based program recommendations.')">
    <title>@yield('title', 'UniversityFinds') — Cebu City University Finder</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('imgs/favicon-32x32.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    @include('layouts.header')
    <div class="page-wrapper">
        @yield('content')
    </div>
    @include('layouts.footer')
    @stack('scripts')
</body>
</html>
