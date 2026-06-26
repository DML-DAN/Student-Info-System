<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Information System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            color-scheme: light;
            --bg: #f6f7fb;
            --surface: rgba(255, 255, 255, 0.92);
            --surface-strong: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --accent: #4f46e5;
            --accent-soft: rgba(79, 70, 229, 0.12);
            --border: rgba(15, 23, 42, 0.08);
            --shadow: 0 18px 42px rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top left, rgba(79, 70, 229, 0.15), transparent 30%),
                        radial-gradient(circle at bottom right, rgba(16, 185, 129, 0.12), transparent 28%),
                        var(--bg);
            color: var(--text);
        }

        .page-shell {
            padding: 2.25rem 1rem 3rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .brand-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.25rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1.2rem;
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
            opacity: 0;
            transform: translateY(14px);
            animation: fadeInUp 0.8s ease-out 0.15s forwards;
        }

        .brand-title {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .brand-tag {
            margin: 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .panel-card,
        .toolbar-chip,
        .note-box {
            opacity: 0;
            transform: translateY(12px);
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .panel-card {
            animation-delay: 0.2s;
        }

        .toolbar-chip {
            animation-delay: 0.25s;
        }

        .note-box {
            animation-delay: 0.3s;
        }

        .panel-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1.5rem;
            box-shadow: var(--shadow);
            padding: 1.75rem;
        }

        .panel-card .card-title {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 0.85rem;
        }

        .form-control,
        .form-select {
            border-radius: 0.9rem;
            border-color: rgba(15, 23, 42, 0.12);
            box-shadow: none;
        }

        .btn {
            transition: transform 0.24s ease, box-shadow 0.24s ease, background-color 0.24s ease, border-color 0.24s ease, color 0.24s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background-color: var(--accent);
            border-color: var(--accent);
            box-shadow: 0 12px 24px rgba(79, 70, 229, 0.16);
        }

        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            box-shadow: 0 16px 30px rgba(79, 70, 229, 0.2);
        }

        .btn-secondary {
            color: var(--text);
            background: transparent;
            border-color: rgba(15, 23, 42, 0.12);
        }

        .btn-secondary:hover {
            background: rgba(15, 23, 42, 0.05);
            border-color: rgba(15, 23, 42, 0.18);
        }

        .btn-outline-secondary:hover {
            background: rgba(15, 23, 42, 0.08);
            border-color: rgba(15, 23, 42, 0.18);
        }

        .btn-outline-danger:hover {
            background: rgba(220, 38, 38, 0.08);
            border-color: rgba(220, 38, 38, 0.2);
            color: #b91c1c;
        }

        .table thead th {
            border-bottom: 1px solid rgba(15, 23, 42, 0.12);
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.8rem;
        }

        .table tbody tr {
            border-radius: 1rem;
        }

        .table tbody tr:hover {
            background: rgba(79, 70, 229, 0.04);
        }

        .toolbar-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 0.9rem;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 0.92rem;
            font-weight: 600;
        }

        .note-box {
            padding: 1rem 1.15rem;
            border-radius: 1rem;
            border: 1px solid rgba(79, 70, 229, 0.12);
            background: rgba(79, 70, 229, 0.05);
            color: var(--muted);
        }

        .footer-note {
            margin-top: 2rem;
            color: var(--muted);
            font-size: 0.95rem;
        }

        @media (max-width: 992px) {
            .page-shell {
                padding-top: 1.5rem;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="brand-bar">
            <div>
                <h1 class="brand-title">Student Information System</h1>
                <p class="brand-tag">A clean records management designed for clarity.</p>
            </div>
            <div class="toolbar-chip">Student dashboard</div>
        </div>

        <main class="mt-4">
            @yield('content')
        </main>

        <p class="footer-note text-center">Built for workflow clarity and easy student record maintenance.</p>
    </div>
</body>
</html>
