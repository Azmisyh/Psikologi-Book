<div class="theme-toggle-container">
    <button id="theme-toggle" class="btn btn-sm btn-theme-toggle" type="button">🌙 Dark</button>
</div>

<style>
    :root {
        --accent: #2563eb;
        --light-bg: #f7f9fc;
        --light-surface: #ffffff;
        --light-surface-2: #f0f4fb;
        --light-border: #d1d9e6;
        --light-text: #0f172a;
        --light-muted: #475569;
        --dark-bg: #141b2d;
        --dark-surface: #1f2a44;
        --dark-surface-2: #202d46;
        --dark-border: #394c6f;
        --dark-text: #e2e8f0;
        --dark-muted: #94a3b8;
    }

    body {
        min-height: 100vh;
        position: relative;
        background-color: var(--light-bg);
        color: var(--light-text);
        transition: background-color .35s ease, color .35s ease;
    }

    body[data-theme="dark"] {
        background-color: var(--dark-bg) !important;
        color: var(--dark-text) !important;
    }

    body,
    body * {
        transition: background-color .25s ease, color .25s ease, border-color .25s ease, box-shadow .25s ease;
    }

    .navbar {
        background-color: var(--light-surface);
        border-bottom: 1px solid var(--light-border);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
    }

    .card,
    .table,
    .form-control,
    .form-select,
    .alert {
        border-radius: 18px;
    }

    .card {
        background-color: var(--light-surface);
        border: 1px solid rgba(15, 23, 42, 0.08);
    }

    .bg-secondary-subtle {
        background-color: var(--light-surface-2) !important;
    }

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

    .btn-primary {
        background-color: var(--accent);
        border-color: transparent;
    }

    .btn-outline-primary {
        color: var(--accent);
        border-color: rgba(37, 99, 235, 0.45);
    }

    .btn-outline-info {
        color: #0ea5e9;
        border-color: rgba(14, 165, 233, 0.45);
    }

    .btn-outline-success {
        color: #16a34a;
        border-color: rgba(22, 163, 74, 0.45);
    }

    .btn-outline-warning {
        color: #d97706;
        border-color: rgba(217, 119, 6, 0.45);
    }

    .btn-outline-danger {
        color: #dc2626;
        border-color: rgba(220, 38, 38, 0.45);
    }

    .theme-toggle-container {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 1000;
    }

    body[data-theme="dark"] .navbar {
        background-color: var(--dark-surface);
        border-bottom-color: var(--dark-border);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    }

    body[data-theme="dark"] .card,
    body[data-theme="dark"] .table,
    body[data-theme="dark"] .form-control,
    body[data-theme="dark"] .form-select,
    body[data-theme="dark"] .alert {
        background-color: var(--dark-surface);
        color: var(--dark-text);
        border-color: var(--dark-border);
    }

    body[data-theme="dark"] .card.bg-secondary-subtle {
        background-color: var(--dark-surface-2) !important;
    }

    body[data-theme="dark"] .bg-light,
    body[data-theme="dark"] .bg-body {
        background-color: var(--dark-bg) !important;
    }

    body[data-theme="dark"] .text-dark,
    body[data-theme="dark"] .text-muted,
    body[data-theme="dark"] .text-secondary {
        color: var(--dark-text) !important;
    }

    body[data-theme="dark"] .btn-theme-toggle {
        background-color: rgba(15, 23, 42, 0.95);
        color: var(--dark-text);
        border-color: rgba(148, 163, 184, 0.25);
    }

    body[data-theme="dark"] .btn-primary {
        background-color: var(--accent) !important;
    }

    body[data-theme="dark"] .btn-outline-primary {
        color: var(--accent) !important;
        border-color: rgba(37, 99, 235, 0.45) !important;
        background-color: rgba(37, 99, 235, 0.08) !important;
    }

    body[data-theme="dark"] .btn-outline-info {
        color: #93c5fd !important;
        border-color: rgba(56, 189, 248, 0.35) !important;
        background-color: rgba(56, 189, 248, 0.08) !important;
    }

    body[data-theme="dark"] .btn-outline-success {
        color: #86efac !important;
        border-color: rgba(22, 163, 74, 0.35) !important;
        background-color: rgba(22, 163, 74, 0.08) !important;
    }

    body[data-theme="dark"] .btn-outline-warning {
        color: #facc15 !important;
        border-color: rgba(252, 211, 77, 0.35) !important;
        background-color: rgba(252, 211, 77, 0.08) !important;
    }

    body[data-theme="dark"] .btn-outline-danger {
        color: #fca5a5 !important;
        border-color: rgba(248, 113, 113, 0.35) !important;
        background-color: rgba(248, 113, 113, 0.08) !important;
    }

    body[data-theme="dark"] a,
    body[data-theme="dark"] .navbar-brand,
    body[data-theme="dark"] .navbar .btn,
    body[data-theme="dark"] .navbar a {
        color: #dbeafe !important;
    }

    body[data-theme="dark"] .theme-toggle-container {
        position: absolute;
        top: 1rem;
        right: 1rem;
    }
</style>

<script>
    (function () {
        const storedTheme = localStorage.getItem('theme') || 'light';
        document.body.setAttribute('data-theme', storedTheme);
        const button = document.getElementById('theme-toggle');
        if (button) {
            button.textContent = storedTheme === 'dark' ? '☀️ Light' : '🌙 Dark';
        }
        if (button) {
            button.addEventListener('click', function () {
                const nextTheme = document.body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                document.body.setAttribute('data-theme', nextTheme);
                localStorage.setItem('theme', nextTheme);
                button.textContent = nextTheme === 'dark' ? '☀️ Light' : '🌙 Dark';
            });
        }
    })();
</script>
