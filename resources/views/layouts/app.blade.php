<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Books') }} - @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @livewireStyles
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
        }

        .sidebar {
            background: #1e293b;
            width: 250px;
            min-height: 100vh;
            padding: 1.5rem;
            position: fixed;
            top: 0;
            left: 0;
        }

        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }

        .sidebar a {
            display: block;
            padding: 0.6rem 0.8rem;
            border-radius: 8px;
            color: #94a3b8;
            text-decoration: none;
            margin-bottom: 4px;
            transition: all .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
            color: #f1f5f9;
        }

        .sidebar .logo {
            font-size: 1.4rem;
            font-weight: 700;
            color: #38bdf8;
            margin-bottom: 2rem;
        }

        .card {
            background: #1e293b;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #334155;
        }

        .btn {
            padding: .5rem 1rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all .2s;
        }

        .btn-primary {
            background: #38bdf8;
            color: #0f172a;
        }

        .btn-primary:hover {
            background: #7dd3fc;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: .25rem .6rem;
            font-size: .85rem;
        }

        .form-input {
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: .5rem .8rem;
            color: #e2e8f0;
            width: 100%;
        }

        .form-input:focus {
            outline: none;
            border-color: #38bdf8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: .75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #334155;
        }

        th {
            color: #94a3b8;
            font-weight: 500;
            font-size: .85rem;
            text-transform: uppercase;
        }

        td {
            color: #e2e8f0;
        }

        .badge {
            padding: .2rem .5rem;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 600;
        }

        .badge-blue {
            background: #1d4ed8;
            color: #bfdbfe;
        }

        .alert {
            padding: .8rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #064e3b;
            color: #6ee7b7;
            border: 1px solid #065f46;
        }

        .alert-danger {
            background: #7f1d1d;
            color: #fca5a5;
            border: 1px solid #991b1b;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
        }

        .modal {
            background: #1e293b;
            border-radius: 12px;
            padding: 2rem;
            width: 100%;
            max-width: 500px;
            border: 1px solid #334155;
        }

        .pagination {
            display: flex;
            gap: .5rem;
            margin-top: 1rem;
        }

        .pagination a,
        .pagination span {
            padding: .4rem .7rem;
            border-radius: 6px;
            background: #334155;
            color: #94a3b8;
            text-decoration: none;
        }

        .pagination .active {
            background: #38bdf8;
            color: #0f172a;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="logo">📚 BooksApp</div>
        <nav>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠
                Dashboard</a>
            <a href="{{ url('publishers') }}"
                class="{{ request()->routeIs('publishers.*') ? 'active' : '' }}">🏢 Publishers</a>
            <a href="{{ url('authors') }}" class="{{ request()->routeIs('authors.*') ? 'active' : '' }}">✍️
                Authors</a>
            <a href="{{ url('books') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}">📖
                Books</a>
            <a href="{{ route('api.docs') }}" target="_blank">📄 API Docs</a>
            <hr style="border-color:#334155; margin: 1rem 0">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger" style="width:100%">Logout</button>
            </form>
        </nav>
    </div>
    <div class="main-content">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
        {{ $slot ?? '' }}
    </div>
    @livewireScripts
</body>

</html>