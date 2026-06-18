<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Manager Panel') | {{ config('app.name', 'ZenTeams') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">

    @stack('styles')
    @yield('head')
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')

    <main class="main-content p-3 p-lg-4 animate__animated animate__fadeIn">
        <div class="container-fluid px-0">
            @include('Project_Manager.partials.flash-messages')
            @yield('content')
        </div>
    </main>

    @yield('modals')

    @stack('scripts')
</body>
</html>
