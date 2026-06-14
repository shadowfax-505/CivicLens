<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CivicLens</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #0b1220;
            --panel: rgba(11, 18, 32, 0.78);
            --panel-soft: rgba(255, 255, 255, 0.06);
            --text: #e5eefc;
            --muted: #9db0cf;
            --accent: #6ee7b7;
            --accent-2: #60a5fa;
            --warn: #fbbf24;
            --danger: #f87171;
            --border: rgba(148, 163, 184, 0.18);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(96, 165, 250, 0.18), transparent 26%),
                radial-gradient(circle at top right, rgba(110, 231, 183, 0.16), transparent 24%),
                linear-gradient(180deg, #08101e 0%, #0b1220 100%);
            color: var(--text);
        }

        .shell {
            min-height: 100vh;
            padding: 40px 24px 56px;
        }

        .wrap {
            max-width: 1180px;
            margin: 0 auto;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.3fr 0.9fr;
            gap: 24px;
            align-items: stretch;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.32);
            backdrop-filter: blur(16px);
        }

        .hero-main {
            padding: 36px;
        }

        .eyebrow {
            display: inline-flex;
            gap: 10px;
            align-items: center;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(96, 165, 250, 0.12);
            color: #bfdbfe;
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        h1 {
            margin: 18px 0 14px;
            font-size: clamp(2.7rem, 6vw, 5.5rem);
            line-height: 0.95;
            letter-spacing: -0.05em;
        }

        .lead {
            max-width: 64ch;
            color: var(--muted);
            font-size: 1.03rem;
            line-height: 1.8;
            margin: 0 0 28px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: 26px;
        }

        .stat {
            padding: 18px;
            border-radius: 18px;
            background: var(--panel-soft);
            border: 1px solid var(--border);
        }

        .stat strong {
            display: block;
            font-size: 1.7rem;
            margin-bottom: 4px;
        }

        .stat span {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .side {
            display: grid;
            gap: 18px;
        }

        .panel {
            padding: 24px;
        }

        .panel h2 {
            margin: 0 0 10px;
            font-size: 1.1rem;
        }

        .meter {
            margin-top: 18px;
            padding: 18px;
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.78);
            border: 1px solid var(--border);
        }

        .meter-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .bar {
            height: 12px;
            border-radius: 999px;
            background: rgba(148, 163, 184, 0.14);
            overflow: hidden;
        }

        .bar > div {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--accent-2), var(--accent));
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .chip {
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            color: var(--text);
            font-size: 0.92rem;
        }

        .section {
            margin-top: 22px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .feature {
            padding: 22px;
        }

        .feature h3 {
            margin: 0 0 8px;
            font-size: 1.02rem;
        }

        .feature p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(248, 113, 113, 0.12);
            color: #fecaca;
            border: 1px solid rgba(248, 113, 113, 0.22);
            font-weight: 600;
        }

        .badge.good {
            background: rgba(110, 231, 183, 0.12);
            color: #d1fae5;
            border-color: rgba(110, 231, 183, 0.2);
        }

        .footer-note {
            margin-top: 20px;
            color: var(--muted);
            font-size: 0.95rem;
        }

        @media (max-width: 960px) {
            .hero,
            .section,
            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }

            .hero {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .shell { padding: 20px 14px 40px; }
            .hero-main { padding: 24px; }
            .section,
            .stat-grid {
                grid-template-columns: 1fr;
            }

            h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <div class="wrap">
            <section class="hero">
                <div class="card hero-main">
                    <div class="eyebrow">Citizen-powered public project verification</div>
                    <h1>CivicLens</h1>
                    <p class="lead">
                        Track public works through two progress streams: official reporting and citizen verification.
                        The platform surfaces the transparency gap, flags suspicious projects, and gives citizens,
                        auditors, journalists, and officials one shared source of truth.
                    </p>

                    <div class="badge {{ $suspiciousProject['flagged'] ? '' : 'good' }}">
                        {{ $suspiciousProject['flagged'] ? 'High-risk project flagged' : 'No critical inconsistencies detected' }}
                    </div>

                    <div class="stat-grid">
                        <div class="stat">
                            <strong>{{ $gap }}%</strong>
                            <span>Transparency gap</span>
                        </div>
                        <div class="stat">
                            <strong>{{ $trustScore }}/100</strong>
                            <span>Project trust score</span>
                        </div>
                        <div class="stat">
                            <strong>{{ $riskLevel }}</strong>
                            <span>Risk classification</span>
                        </div>
                        <div class="stat">
                            <strong>{{ number_format($sampleProject['budget_used']) }}%</strong>
                            <span>Budget utilized</span>
                        </div>
                    </div>
                </div>

                <aside class="side">
                    <div class="card panel">
                        <h2>{{ $sampleProject['name'] }}</h2>
                        <div class="meter">
                            <div class="meter-row">
                                <span>Official progress</span>
                                <strong>{{ $sampleProject['official_progress'] }}%</strong>
                            </div>
                            <div class="bar"><div style="width: {{ $sampleProject['official_progress'] }}%"></div></div>
                        </div>
                        <div class="meter">
                            <div class="meter-row">
                                <span>Citizen verified progress</span>
                                <strong>{{ $sampleProject['citizen_verified_progress'] }}%</strong>
                            </div>
                            <div class="bar"><div style="width: {{ $sampleProject['citizen_verified_progress'] }}%; background: linear-gradient(90deg, #f59e0b, #f97316);"></div></div>
                        </div>
                        <div class="chips">
                            <span class="chip">District: {{ $sampleProject['district'] }}</span>
                            <span class="chip">Delay: {{ $sampleProject['delay_days'] }} days</span>
                            <span class="chip">Flagged: {{ $suspiciousProject['flagged'] ? 'Yes' : 'No' }}</span>
                        </div>
                    </div>

                    <div class="card panel">
                        <h2>Rule-based intelligence</h2>
                        <p class="lead" style="margin-bottom: 0; font-size: 0.97rem;">
                            CivicLens uses transparent rules instead of black-box AI to detect delays, completion gaps,
                            and suspicious budget usage. That keeps the research angle auditable and defensible.
                        </p>
                    </div>
                </aside>
            </section>

            <section class="section">
                <div class="card feature">
                    <h3>Official vs citizen progress</h3>
                    <p>Every project carries two timelines: what the agency reports and what people on the ground verify.</p>
                </div>
                <div class="card feature">
                    <h3>Transparency gap scoring</h3>
                    <p>The platform converts disagreement into a measurable transparency gap that auditors and journalists can investigate.</p>
                </div>
                <div class="card feature">
                    <h3>GIS-ready oversight</h3>
                    <p>Roads, bridges, schools, and hospitals can later be mapped by district, agency, budget, status, and risk.</p>
                </div>
            </section>

            @if (! empty($suspiciousProject['reasons']))
                <div class="card panel" style="margin-top: 18px;">
                    <h2>Detection notes</h2>
                    <div class="chips">
                        @foreach ($suspiciousProject['reasons'] as $reason)
                            <span class="chip">{{ $reason }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <p class="footer-note">
                Prepared as the foundation for a Laravel-based civic verification platform with dashboards for citizens,
                contractors, officers, auditors, and journalists.
            </p>
        </div>
    </div>
</body>
</html>