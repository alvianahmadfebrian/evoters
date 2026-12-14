<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light only">
    <meta name="supported-color-schemes" content="light">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('code') — @yield('title') | eVoters.id</title>
    <link rel="icon" href="/images/favicon-icon.png?v=20261214" type="image/png">
    <link rel="shortcut icon" href="/images/favicon-icon.png?v=20261214" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light only;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(circle at 12% 10%, rgba(212, 175, 55, 0.14), transparent 40%),
                radial-gradient(circle at 88% 85%, rgba(22, 39, 80, 0.10), transparent 45%),
                #f8fafc;
            color: #0f172a;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }
        .top-accent {
            height: 4px;
            width: 100%;
            background: linear-gradient(90deg, #0f1c3b 0%, #d4af37 50%, #1e3a8a 100%);
        }
        .wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 18px;
        }
        .card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 24px 60px -20px rgba(15, 23, 42, 0.14);
        }
        .card-header {
            background: linear-gradient(135deg, #1a2e5c 0%, #162750 55%, #0f1c3b 100%);
            padding: 32px 28px 28px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .card-header::before {
            content: '';
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            top: -70px;
            right: -60px;
            pointer-events: none;
        }
        .card-header::after {
            content: '';
            position: absolute;
            inset: auto 0 0 0;
            height: 4px;
            background: linear-gradient(90deg, #b8891e, #f2d06b, #b8891e);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.96);
            padding: 8px 16px;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.25);
        }
        .brand img {
            height: 30px;
            width: auto;
            display: block;
        }
        .code-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(212, 175, 55, 0.16);
            border: 1px solid rgba(242, 208, 107, 0.4);
            color: #fde68a;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .code-big {
            font-family: 'JetBrains Mono', monospace;
            font-size: 56px;
            line-height: 1;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.04em;
        }
        .card-body {
            padding: 28px 28px 30px;
            text-align: center;
        }
        .title {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
            margin-bottom: 10px;
        }
        .desc {
            font-size: 14px;
            line-height: 1.65;
            color: #475569;
            margin-bottom: 24px;
        }
        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px 18px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .btn:active {
            transform: scale(0.98);
        }
        .btn-primary {
            background: linear-gradient(135deg, #1a2e5c, #162750);
            color: #ffffff;
            box-shadow: 0 10px 24px -10px rgba(22, 39, 80, 0.55);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #213a73, #1a2e5c);
        }
        .btn-secondary {
            background: #f1f5f9;
            color: #1e293b;
            border: 1px solid #e2e8f0;
        }
        .btn-secondary:hover {
            background: #e2e8f0;
        }
        .footer-note {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            font-size: 11px;
            color: #94a3b8;
            font-weight: 500;
        }
        @media (min-width: 480px) {
            .actions {
                flex-direction: row;
            }
        }
    </style>
</head>
<body>
    <div class="top-accent"></div>

    <main class="wrap">
        <section class="card" role="alert">
            <div class="card-header">
                <a href="/" class="brand" aria-label="eVoters.id">
                    <img src="/images/logo2.png?v=20261207" alt="eVoters.id">
                </a>
                <div>
                    <span class="code-pill">ERROR @yield('code')</span>
                </div>
                <div class="code-big">@yield('code')</div>
            </div>

            <div class="card-body">
                <h1 class="title">@yield('title')</h1>
                <p class="desc">@yield('message')</p>

                <div class="actions">
                    @hasSection('primary_action')
                        @yield('primary_action')
                    @else
                        <a href="/" class="btn btn-primary">Kembali ke Beranda</a>
                    @endif

                    @hasSection('secondary_action')
                        @yield('secondary_action')
                    @else
                        <a href="/events" class="btn btn-secondary">Lihat Daftar Event</a>
                    @endif
                </div>

                <p class="footer-note">
                    e-Voters.id &bull; Platform Voting Digital Terpercaya &amp; Real-Time
                </p>
            </div>
        </section>
    </main>
</body>
</html>
