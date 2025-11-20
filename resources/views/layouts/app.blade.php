<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Ticketing System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS (CDN) -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

  
    <style>
        body {
            background: radial-gradient(circle at top left, #e0f2fe, #f9fafb);
        }
        .navbar {
            background: linear-gradient(90deg, #0f172a, #1d4ed8) !important;
        }
        .navbar-brand {
            letter-spacing: .03em;
        }
        .card {
            border-radius: 0.9rem;
            border: none;
        }
        .card.highlight-card {
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            color: #f9fafb;
        }
        .shadow-soft {
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.18);
        }
        .badge-pill {
            border-radius: 999px;
        }
        .badge-status-open {
            background: #22c55e;
        }
        .badge-status-in-progress {
            background: #eab308;
        }
        .badge-status-closed {
            background: #6b7280;
        }
        footer {
            backdrop-filter: blur(8px);
            background: linear-gradient(90deg, #020617, #0f172a);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary-subtle">
    <div class="container-lg">
        <a class="navbar-brand fw-semibold" href="{{ route('home') }}">
            <span class="text-primary">●</span> Ticketing System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="mainNavbar" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                        Projects
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('tickets.index') }}" class="nav-link {{ request()->routeIs('tickets.index') ? 'active' : '' }}">
                        Tickets
                    </a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a href="{{ route('tickets.create') }}" class="btn btn-sm btn-primary px-3">
                        + New Ticket
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container-lg py-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success shadow-sm mb-3">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

<footer class="border-top bg-dark text-white-50 py-3 mt-auto">
    <div class="container-lg d-flex justify-content-between small">
        <span>@2025 ELYN GUMANID All Rights Reserved</span>
        <span>Built with Laravel &amp; Bootstrap</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>