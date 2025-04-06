{{-- resources/views/admin/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- Important for AJAX if needed --}}

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    {{-- You might have a specific admin CSS/JS entry point, or use the default app ones --}}
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/admin.css']) {{-- Added admin.css --}}

    {{-- Basic Admin Styling (or link to your admin CSS file) --}}
    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f8f9fa;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 250px;
            background-color: #343a40;
            color: #fff;
            padding: 20px;
        }

        .admin-sidebar h3 {
            color: #fff;
            margin-bottom: 20px;
        }

        .admin-sidebar a {
            color: #adb5bd;
            display: block;
            padding: 8px 0;
            text-decoration: none;
        }

        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            color: #fff;
        }

        .admin-content {
            flex-grow: 1;
            padding: 30px;
        }

        .card {
            background-color: #fff;
            border-radius: 0.375rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card-header {
            padding: 1rem 1.25rem;
            background-color: #EDEEF0FF;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            color: rgb(22, 22, 22);
        }

        .card-body {
            padding: 1.25rem;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }

        .alert-success {
            color: #0f5132;
            background-color: #d1e7dd;
            border-color: #badbcc;
        }

        .alert-danger {
            color: #842029;
            background-color: #f8d7da;
            border-color: #f5c2c7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
            background-color: #fff;
        }

        th,
        td {
            padding: 0.75rem;
            vertical-align: top;
            border-top: 1px solid #dee2e6;
            text-align: left;
        }

        thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #dee2e6;
            background-color: #e9ecef;
        }

        .btn {
            display: inline-block;
            font-weight: 400;
            color: #212529;
            text-align: center;
            vertical-align: middle;
            cursor: pointer;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .btn-primary {
            color: #fff;
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-secondary {
            color: #fff;
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-success {
            color: #fff;
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-warning {
            color: #212529;
            background-color: #ffc107;
            border-color: #ffc107;
        }

        .btn-danger {
            color: #fff;
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: .875rem;
            line-height: 1.5;
            border-radius: 0.2rem;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            box-sizing: border-box;
        }

        /* Added box-sizing */
        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: inline-block;
            margin-bottom: .5rem;
            font-weight: 600;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 80%;
        }

        .is-invalid {
            border-color: #dc3545;
        }

        .img-thumbnail {
            max-width: 80px;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="admin-container">
        {{-- Sidebar --}}
        <aside class="admin-sidebar">
            <h3>Admin Panel</h3>
            <nav>
                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt fa-fw"></i> Dashboard
                </a>
                <a href="{{ route('admin.schools.index') }}"
                    class="{{ request()->routeIs('admin.schools.*') ? 'active' : '' }}">
                    <i class="fas fa-school fa-fw"></i> Schools
                </a>
                {{-- Add links for Programs, Requirements, Users etc. later --}}
                <a href="{{ route('admin.programs.index') }}"
                    class="{{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">
                    <i class="fas fa-book-open fa-fw"></i> Programs
                </a>

                {{-- Add this link for Requirements --}}
                <a href="{{ route('admin.requirements.index') }}"
                    class="{{ request()->routeIs('admin.requirements.*') ? 'active' : '' }}">
                    <i class="fas fa-list-check fa-fw"></i> Requirements
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users fa-fw"></i> Users
                </a>

                <hr style="border-color: rgba(255,255,255,0.1);">

                {{-- Link to public site --}}
                <a href="{{ route('schools.index') }}" target="_blank"><i class="fas fa-globe fa-fw"></i> View Public
                    Site</a>


                {{-- Logout Link (assuming you use Laravel's default auth) --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="fas fa-sign-out-alt fa-fw"></i> {{ __('Log Out') }}
                    </a>
                </form>
            </nav>
        </aside>

        {{-- Main Content Area --}}
        <main class="admin-content">
            {{-- Display Flashed Session Messages --}}
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Content from specific views will be injected here --}}
            @yield('content')
        </main>
    </div>
</body>

</html>
