<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lumen CRUD API')</title>
    <link rel="icon" href="data:,">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --page-bg: #f8fafc;
            --ink: #172033;
            --muted: #64748b;
            --line: #e2e8f0;
            --accent: #4f46e5;
            --accent-soft: #eef2ff;
        }

        body {
            min-height: 100vh;
            background: var(--page-bg);
            color: var(--ink);
            font-family: "Plus Jakarta Sans", Inter, system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: .925rem;
        }

        .app-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            min-height: 68px;
            background: rgba(255, 255, 255, .94);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
        }

        .brand-mark {
            color: var(--ink);
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: -.04em;
            text-decoration: none;
        }

        .brand-dot {
            display: inline-block;
            width: 9px;
            height: 9px;
            margin-right: .55rem;
            border-radius: 50%;
            background: var(--accent);
            vertical-align: 1px;
        }

        .source-badge {
            padding: .4rem .7rem;
            border: 1px solid #c7d2fe;
            border-radius: 999px;
            background: var(--accent-soft);
            color: #4338ca;
            font-size: .75rem;
            font-weight: 600;
        }

        main.container {
            padding-top: 2rem;
            padding-bottom: 3rem;
        }

        .card {
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .045);
        }

        .card-body {
            padding: 1.5rem;
        }

        h1, h2, h3, h4, h5 {
            color: var(--ink);
            font-weight: 700;
            letter-spacing: -.035em;
        }

        .page-title {
            margin-bottom: .35rem;
            font-size: clamp(1.45rem, 3vw, 1.8rem);
        }

        .page-subtitle {
            color: var(--muted);
        }

        .btn {
            border-radius: 999px;
            font-weight: 600;
            transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease, box-shadow 150ms ease, transform 150ms ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            border-color: var(--accent);
            background: var(--accent);
        }

        .btn-primary:hover {
            border-color: #4338ca;
            background: #4338ca;
        }

        .btn-soft {
            border: 1px solid #c7d2fe;
            background: var(--accent-soft);
            color: #4338ca;
        }

        .btn-soft:hover {
            border-color: #a5b4fc;
            background: #e0e7ff;
            color: #3730a3;
        }

        .btn-outline-secondary {
            border-color: #cbd5e1;
            color: #475569;
        }

        .btn-outline-secondary:hover {
            border-color: #94a3b8;
            background: #f1f5f9;
            color: #334155;
        }

        .btn-outline-danger {
            border-color: #fecaca;
            color: #b91c1c;
        }

        .btn-outline-danger:hover {
            border-color: #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }

        .form-label {
            margin-bottom: .45rem;
            color: #334155;
            font-size: .85rem;
            font-weight: 600;
        }

        .form-control {
            min-height: 44px;
            border-color: #dbe3ee;
            border-radius: 10px;
            color: var(--ink);
        }

        .form-control:focus {
            border-color: #a5b4fc;
            box-shadow: 0 0 0 .22rem rgba(79, 70, 229, .12);
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--ink);
        }

        .table > :not(caption) > * > * {
            padding: .9rem 1rem;
            border-bottom-color: #edf1f6;
        }

        .table thead th {
            background: #f8fafc;
            color: var(--muted);
            font-size: .74rem;
            font-weight: 700;
            letter-spacing: .045em;
            text-transform: uppercase;
        }

        .table tbody tr {
            transition: background-color 150ms ease;
        }

        .table tbody tr:hover {
            background: #f8faff;
        }

        .table tbody tr:last-child > * {
            border-bottom: 0;
        }

        .numeric {
            font-variant-numeric: tabular-nums;
        }

        .detail-list {
            margin: 0;
        }

        .detail-row {
            display: grid;
            grid-template-columns: minmax(110px, 180px) 1fr;
            gap: 1rem;
            padding: .95rem 0;
            border-bottom: 1px solid #edf1f6;
        }

        .detail-row:last-child {
            border-bottom: 0;
        }

        .detail-row dt {
            margin: 0;
            color: var(--muted);
            font-size: .85rem;
            font-weight: 600;
        }

        .detail-row dd {
            margin: 0;
            font-weight: 600;
        }

        @media (max-width: 575.98px) {
            main.container {
                padding-top: 1.4rem;
            }

            .card-body {
                padding: 1.15rem;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: .35rem;
            }
        }
    </style>
</head>
<body>
<nav class="navbar app-navbar">
    <div class="container">
        <a class="brand-mark" href="/employees"><span class="brand-dot"></span>Lumen</a>
        <div class="d-flex align-items-center gap-2">
            @if(!empty($source))
                <span class="source-badge">Sumber · {{ $source }}</span>
            @endif
            @if(!empty($showLogout))
                <form action="/logout" method="POST" class="d-inline">
                    <button type="submit" class="btn btn-outline-secondary btn-sm px-3">Logout</button>
                </form>
            @endif
        </div>
    </div>
</nav>

<main class="container">
    @yield('content')
</main>
</body>
</html>
