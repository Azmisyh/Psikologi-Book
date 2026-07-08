<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --accent: #2563eb;
            --light-bg: #f7f9fc;
            --light-surface: #ffffff;
            --light-surface-2: #f0f4fb;
            --light-border: #d1d9e6;
            --light-text: #0f172a;
            --light-muted: #475569;
            --dark-bg: #111827;
            --dark-surface: #1e293b;
            --dark-surface-2: #273449;
            --dark-border: #334155;
            --dark-text: #e2e8f0;
            --dark-muted: #94a3b8;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background-color: var(--light-bg);
            color: var(--light-text);
            transition: background-color .35s ease, color .35s ease;
        }
        body[data-theme="dark"] {
            background-color: var(--dark-bg);
            color: var(--dark-text);
        }
        .app-shell { min-height: 100vh; }
        .navbar {
            background-color: var(--light-surface);
            border-bottom: 1px solid var(--light-border);
        }
        .bg-surface {
            background-color: var(--light-surface);
            border: 1px solid rgba(15, 23, 42, 0.08);
        }
        .bg-surface-soft {
            background-color: var(--light-surface-2);
        }
        .card, .table, .form-control, .form-select, .alert {
            border-radius: 1rem;
        }
        .table { background-color: var(--light-surface); }
        .table thead { background-color: rgba(15, 23, 42, 0.03); }
        .table-hover tbody tr:hover { background-color: rgba(37, 99, 235, 0.06); }
        .btn-theme-toggle {
            min-width: 110px;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            border: 1px solid rgba(37, 99, 235, 0.2);
            background-color: rgba(255, 255, 255, 0.95);
            color: var(--light-text);
            font-weight: 600;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }
        .navbar .btn-theme-toggle {
            min-width: 120px;
        }
        .page-actions > * + * { margin-left: 0.5rem; }
        .shadow-soft { box-shadow: 0 16px 48px rgba(15, 23, 42, 0.08); }
        @media (max-width: 767px) {
            .navbar .btn, .navbar .form-inline { width: 100%; }
            .navbar .d-flex { flex-direction: column; align-items: stretch; }
        }
        body[data-theme="dark"] .navbar {
            background-color: var(--dark-surface);
            border-color: var(--dark-border);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
        }
        body[data-theme="dark"] .bg-surface,
        body[data-theme="dark"] .table,
        body[data-theme="dark"] .form-control,
        body[data-theme="dark"] .form-select,
        body[data-theme="dark"] .alert {
            background-color: var(--dark-surface);
            color: var(--dark-text);
            border-color: var(--dark-border);
        }
        body[data-theme="dark"] .bg-surface-soft {
            background-color: var(--dark-surface-2);
        }
        body[data-theme="dark"] .table thead { background-color: rgba(226, 232, 240, 0.08); }
        body[data-theme="dark"] .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.08); }
        body[data-theme="dark"] .text-muted { color: var(--dark-muted) !important; }
        body[data-theme="dark"] .btn-theme-toggle {
            background-color: rgba(15, 23, 42, 0.95);
            color: var(--dark-text);
            border-color: rgba(148, 163, 184, 0.25);
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <nav class="navbar navbar-expand-lg shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="{{ auth()->user()->role === 'user' ? route('member.portal') : route('dashboard') }}">Perpustakaan Digital</a>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if(auth()->user()->role === 'user')
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('member.portal') }}">Portal Member</a>
                        <a class="btn btn-outline-info btn-sm" href="{{ route('member.search', ['q' => '']) }}">Cari Buku</a>
                    @else
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('books.index') }}">Data Buku</a>
                        <a class="btn btn-outline-info btn-sm" href="{{ route('categories.index') }}">Kategori</a>
                        <a class="btn btn-outline-success btn-sm" href="{{ route('members.index') }}">Anggota</a>
                        <a class="btn btn-outline-warning btn-sm" href="{{ route('loans.index') }}">Peminjaman</a>
                        <a class="btn btn-outline-danger btn-sm" href="{{ route('fines.index') }}">Denda</a>
                    @endif
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-secondary text-white">{{ ucfirst(auth()->user()->role) }}</span>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
                    <button id="theme-toggle" class="btn btn-sm btn-theme-toggle" type="button">🌙 Dark</button>
                </div>
            </div>
        </nav>
        <div class="container py-4">
            @yield('content')
        </div>
    </div>
    <script>
        (function() {
            const storedTheme = localStorage.getItem('theme') || 'light';
            const body = document.body;
            const button = document.getElementById('theme-toggle');
            body.setAttribute('data-theme', storedTheme);
            if (button) {
                button.textContent = storedTheme === 'dark' ? '☀️ Light' : '🌙 Dark';
                button.addEventListener('click', function() {
                    const nextTheme = body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                    body.setAttribute('data-theme', nextTheme);
                    localStorage.setItem('theme', nextTheme);
                    button.textContent = nextTheme === 'dark' ? '☀️ Light' : '🌙 Dark';
                });
            }
        })();
    </script>
</body>
</html>
