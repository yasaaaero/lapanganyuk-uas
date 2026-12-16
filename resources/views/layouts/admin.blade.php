<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Lapanganyuk Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        :root {
            --deep-blue: #143D60;
            --teal-blue: #27667B;
            --soft-green: #A0C878;
            --light-lime: #DDEB9D;
            --page-bg: #f5f8ec;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page-bg);
            color: var(--deep-blue);
            font-family: Arial, sans-serif;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            padding: 22px;
            gap: 22px;
        }

        .admin-sidebar {
            width: 250px;
            flex-shrink: 0;
            background: var(--deep-blue);
            color: white;
            border-radius: 20px;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
        }

        .admin-brand {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
            padding: 8px 10px 28px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .admin-menu {
            margin-top: 28px;
        }

        .admin-menu a {
            display: block;
            padding: 13px 15px;
            margin-bottom: 8px;
            color: rgba(255,255,255,.8);
            text-decoration: none;
            border-radius: 10px;
            transition: .2s;
        }

        .admin-menu a:hover,
        .admin-menu a.active {
            background: var(--soft-green);
            color: var(--deep-blue);
            font-weight: 700;
        }

        .admin-logout {
            margin-top: auto;
            padding-top: 25px;
        }

        .admin-logout button {
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 10px;
            color: white;
            background: transparent;
        }

        .admin-logout button:hover {
            background: #27667B;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
            padding: 15px 10px;
        }

        .admin-heading {
            margin-bottom: 28px;
        }

        .admin-heading h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--deep-blue);
        }

        .admin-card {
            background: white;
            border: 0;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(20,61,96,.07);
        }

        .btn-green {
            background: var(--soft-green);
            color: var(--deep-blue);
            border: 0;
            font-weight: 700;
        }

        .btn-green:hover {
            background: var(--light-lime);
            color: var(--deep-blue);
        }

        .table thead th {
            background: #edf4df;
            color: var(--deep-blue);
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .admin-wrapper {
                flex-direction: column;
                padding: 12px;
            }

            .admin-sidebar {
                width: 100%;
            }

            .admin-menu {
                margin-top: 15px;
            }

            .admin-main {
                padding: 10px 2px;
            }
        }
    </style>
</head>
<body>

<div class="admin-wrapper">

    <aside class="admin-sidebar">
        <div class="admin-brand">LAPANGANYUK</div>

        <nav class="admin-menu">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.lapangans.index') }}"
               class="{{ request()->routeIs('admin.lapangans.*') ? 'active' : '' }}">
                Data Lapangan
            </a>
        </nav>

        <div class="admin-logout">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        @yield('content')
    </main>

</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>