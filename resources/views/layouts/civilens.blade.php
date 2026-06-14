<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'CivicLens' }}</title>
    <style>
        :root {
            --bg: #0f1418;
            --surface: rgba(27, 32, 36, 0.76);
            --surface-strong: rgba(37, 43, 47, 0.92);
            --border: rgba(255, 255, 255, 0.1);
            --text: #dee3e9;
            --muted: #9fb0bf;
            --primary: #89ceff;
            --primary-strong: #0ea5e9;
            --secondary: #4fdbc8;
            --tertiary: #ffb86e;
            --danger: #ff8a80;
            --success: #71f8e4;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(14, 165, 233, 0.18), transparent 24%),
                radial-gradient(circle at top right, rgba(79, 219, 200, 0.14), transparent 20%),
                linear-gradient(180deg, #08101e 0%, var(--bg) 100%);
            color: var(--text);
        }

        a { color: inherit; text-decoration: none; }

        .shell {
            min-height: 100vh;
            padding: 24px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            padding: 18px 22px;
            border: 1px solid var(--border);
            border-radius: 22px;
            background: rgba(15, 20, 24, 0.72);
            backdrop-filter: blur(24px);
            margin-bottom: 22px;
        }

        .brand {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .brand strong {
            font-size: 1.05rem;
            letter-spacing: 0.02em;
        }

        .brand span,
        .meta {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .pill,
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.04);
            font-size: 0.92rem;
        }

        .nav-link.active {
            background: rgba(14, 165, 233, 0.16);
            border-color: rgba(14, 165, 233, 0.28);
            color: #dff4ff;
        }

        .content {
            max-width: 1400px;
            margin: 0 auto;
        }

        .grid {
            display: grid;
            gap: 18px;
        }

        .grid.cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid.cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid.cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }

        .hero,
        .card {
            border: 1px solid var(--border);
            background: var(--surface);
            border-radius: 24px;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        .hero {
            padding: 28px;
        }

        .hero h1,
        .section-title {
            margin: 0;
            letter-spacing: -0.03em;
        }

        .hero h1 {
            font-size: clamp(2rem, 5vw, 4rem);
            line-height: 0.98;
            max-width: 12ch;
        }

        .hero p {
            max-width: 68ch;
            color: var(--muted);
            line-height: 1.7;
            margin: 18px 0 0;
        }

        .section {
            margin-top: 18px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 16px;
            margin-bottom: 14px;
        }

        .section-header p {
            margin: 0;
            color: var(--muted);
        }

        .card {
            padding: 18px;
        }

        .metric {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .metric strong {
            font-size: 1.8rem;
            line-height: 1;
        }

        .metric span,
        .card p,
        .table th,
        .table td,
        .list-item,
        .filter-chip {
            color: var(--muted);
        }

        .bar {
            height: 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }

        .bar > div {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--primary-strong), var(--secondary));
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            font-size: 0.94rem;
        }

        .table th { color: #d9e8f6; font-weight: 600; }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.88rem;
        }

        .badge.primary {
            background: rgba(14, 165, 233, 0.16);
            color: #dff4ff;
        }

        .badge.secondary {
            background: rgba(79, 219, 200, 0.14);
            color: #d8fff7;
        }

        .badge.warning {
            background: rgba(255, 184, 110, 0.12);
            color: #ffe1c2;
        }

        .badge.danger {
            background: rgba(255, 138, 128, 0.12);
            color: #ffd5d1;
        }

        .filters,
        .chips,
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filter-chip {
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.03);
            font-size: 0.92rem;
        }

        .list {
            display: grid;
            gap: 12px;
        }

        .list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .map-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 18px;
        }

        .map {
            min-height: 420px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background:
                radial-gradient(circle at 20% 20%, rgba(14, 165, 233, 0.18), transparent 18%),
                radial-gradient(circle at 70% 35%, rgba(79, 219, 200, 0.18), transparent 18%),
                radial-gradient(circle at 45% 70%, rgba(255, 184, 110, 0.14), transparent 22%),
                linear-gradient(180deg, rgba(10, 15, 19, 0.9), rgba(27, 32, 36, 0.95));
            position: relative;
            overflow: hidden;
        }

        .pin {
            position: absolute;
            width: 16px;
            height: 16px;
            border-radius: 999px;
            box-shadow: 0 0 0 10px rgba(255, 255, 255, 0.05);
        }

        .pin.blue { background: var(--primary-strong); }
        .pin.teal { background: var(--secondary); }
        .pin.orange { background: var(--tertiary); }
        .pin.red { background: var(--danger); }

        .map-legend {
            position: absolute;
            left: 18px;
            bottom: 18px;
            display: grid;
            gap: 8px;
            padding: 14px;
            border-radius: 16px;
            background: rgba(15, 20, 24, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .map-legend span { font-size: 0.9rem; color: var(--muted); }

        .footer-note {
            margin-top: 18px;
            color: var(--muted);
            font-size: 0.94rem;
        }

        @media (max-width: 1100px) {
            .grid.cols-4,
            .grid.cols-3,
            .grid.cols-2,
            .map-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 760px) {
            .shell { padding: 14px; }
            .topbar { padding: 14px; }
            .grid.cols-4,
            .grid.cols-3,
            .grid.cols-2,
            .map-grid {
                grid-template-columns: 1fr;
            }

            .section-header,
            .topbar {
                flex-direction: column;
                align-items: stretch;
            }

            .nav { justify-content: flex-start; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <div class="content">
            <header class="topbar">
                <div class="brand">
                    <strong>CivicLens</strong>
                    <span>{{ $subtitle ?? 'Citizen-powered public project verification' }}</span>
                </div>
                <nav class="nav">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('submissions.index') ? 'active' : '' }}" href="{{ route('submissions.index') }}">My Submissions</a>
                    <a class="nav-link {{ request()->routeIs('gis.index') ? 'active' : '' }}" href="{{ route('gis.index') }}">GIS</a>
                    <a class="nav-link {{ request()->routeIs('officer.dashboard') ? 'active' : '' }}" href="{{ route('officer.dashboard') }}">Officer</a>
                </nav>
            </header>

            @yield('content')
        </div>
    </div>
</body>
</html>