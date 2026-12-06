<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Hasil Voting — {{ $event->title }}</title>
    <link rel="shortcut icon" href="/images/logo2.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .toolbar {
            position: sticky;
            top: 0;
            z-index: 20;
            background: #162750;
            color: #ffffff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.16);
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .btn-gold {
            background: #ce922c;
            color: #ffffff;
        }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
        }

        .sheet {
            max-width: 210mm;
            margin: 24px auto;
            background: #ffffff;
            padding: 18mm 16mm;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        .report-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 14px;
            border-bottom: 2px solid #162750;
            margin-bottom: 18px;
        }

        .report-header img {
            height: 40px;
            width: auto;
        }

        .report-meta {
            text-align: right;
            font-size: 11px;
            color: #475569;
            line-height: 1.5;
        }

        .report-title {
            margin: 0 0 4px;
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
        }

        .report-sub {
            margin: 0 0 16px;
            font-size: 12px;
            color: #64748b;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .kpi-box {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 12px;
            background: #f8fafc;
        }

        .kpi-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 4px;
        }

        .kpi-val {
            font-size: 15px;
            font-weight: 800;
            font-family: 'JetBrains Mono', monospace;
            color: #0f172a;
        }

        h2 {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #162750;
            margin: 20px 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-bottom: 16px;
        }

        th {
            background: #162750;
            color: #ffffff;
            text-align: left;
            padding: 7px 9px;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        td {
            padding: 7px 9px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        .num {
            text-align: right;
            font-family: 'JetBrains Mono', monospace;
        }

        .center {
            text-align: center;
        }

        .bar-track {
            width: 90px;
            height: 7px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
            display: inline-block;
            vertical-align: middle;
        }

        .bar-fill {
            height: 100%;
            background: #ce922c;
            border-radius: 999px;
        }

        .total-row td {
            background: #fdfaf3 !important;
            font-weight: 800;
            border-top: 2px solid #cbd5e1;
        }

        .report-footer {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #64748b;
        }

        @media print {
            body {
                background: #ffffff;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                max-width: none;
                margin: 0;
                padding: 0;
                border-radius: 0;
                box-shadow: none;
            }
            tr, .kpi-box {
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- Print Toolbar (Hidden on PDF/Print) -->
    <div class="toolbar no-print">
        <div style="font-size: 13px; font-weight: 700;">
            Pratinjau Laporan PDF &mdash; {{ $event->title }}
        </div>
        <div class="toolbar-actions">
            <a href="{{ route('cms.events.results', array_filter(['event' => $event->id, 'category' => $selectedCategory?->slug])) }}" class="btn btn-ghost">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <button type="button" onclick="window.print()" class="btn btn-gold">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <div class="sheet">
        <div class="report-header">
            <img src="{{ asset('images/logo2.png') }}?v=20261205" alt="eVoters.id">
            <div class="report-meta">
                <div><strong>LAPORAN RESMI HASIL VOTING</strong></div>
                <div>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</div>
                <div>Kategori: <strong>{{ $selectedCategory ? $selectedCategory->name : 'Semua Kategori' }}</strong></div>
            </div>
        </div>

        <h1 class="report-title">{{ $event->title }}</h1>
        <p class="report-sub">
            Jadwal: {{ $event->start_time ? $event->start_time->format('d M Y H:i') : 'Fleksibel' }}
            &mdash;
            {{ $event->end_time ? $event->end_time->format('d M Y H:i') . ' WIB' : 'Selesai' }}
            &bull; Status: <strong style="text-transform: uppercase;">{{ $event->status }}</strong>
        </p>

        <div class="kpi-grid">
            <div class="kpi-box">
                <div class="kpi-label">Total Suara Sah</div>
                <div class="kpi-val">{{ number_format($totalVotes, 0, ',', '.') }}</div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Transaksi / Pemilih</div>
                <div class="kpi-val">{{ number_format($totalVoters, 0, ',', '.') }}</div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Jumlah Kandidat</div>
                <div class="kpi-val">{{ $candidates->count() }}</div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Total Uang Masuk</div>
                <div class="kpi-val">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
        </div>

        <h2>A. Klasemen Perolehan Kandidat</h2>
        <table>
            <thead>
                <tr>
                    <th class="center" style="width: 52px;">Rank</th>
                    <th class="center" style="width: 56px;">No.</th>
                    <th>Nama Kandidat</th>
                    <th>Kategori</th>
                    <th class="num">Suara</th>
                    <th class="num">Porsi</th>
                    <th class="center" style="width: 110px;">Grafik</th>
                </tr>
            </thead>
            <tbody>
                @forelse($candidates as $idx => $candidate)
                    @php
                        $votesQty = (int) ($candidate->votes_sum_quantity ?? 0);
                        $pct = $totalVotes > 0 ? round(($votesQty / $totalVotes) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td class="center"><strong>#{{ $idx + 1 }}</strong></td>
                        <td class="center" style="font-family: 'JetBrains Mono', monospace;">{{ sprintf('%02d', $candidate->candidate_number) }}</td>
                        <td><strong>{{ $candidate->name }}</strong></td>
                        <td>{{ $candidate->category ? $candidate->category->name : 'Umum' }}</td>
                        <td class="num"><strong>{{ number_format($votesQty, 0, ',', '.') }}</strong></td>
                        <td class="num">{{ $pct }}%</td>
                        <td class="center">
                            <span class="bar-track"><span class="bar-fill" style="width: {{ $pct }}%;"></span></span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="center">Belum ada kandidat.</td>
                    </tr>
                @endforelse
                <tr class="total-row">
                    <td colspan="4" class="num">TOTAL SUARA SAH</td>
                    <td class="num">{{ number_format($totalVotes, 0, ',', '.') }}</td>
                    <td class="num">{{ $totalVotes > 0 ? '100%' : '0%' }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <h2>B. Riwayat Pemilih &amp; Uang Masuk (Suara Sah)</h2>
        <table>
            <thead>
                <tr>
                    <th class="center" style="width: 36px;">No</th>
                    <th>Waktu</th>
                    <th>Nama Pemilih</th>
                    <th>Kandidat Pilihan</th>
                    <th class="center">Metode</th>
                    <th class="num">Suara</th>
                    <th class="num">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($votes as $i => $vote)
                    @php
                        $vName = $vote->voter_name ?: 'Voter #' . substr($vote->voter_identifier, 0, 6);
                        $method = $vote->amount > 0 ? 'QRIS' : ($event->voting_type === 'public_email' ? 'OTP' : 'Token');
                        $ts = $vote->voted_at ?? $vote->created_at;
                    @endphp
                    <tr>
                        <td class="center">{{ $i + 1 }}</td>
                        <td>{{ $ts->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $vName }}</strong></td>
                        <td>
                            {{ $vote->candidate ? '#' . sprintf('%02d', $vote->candidate->candidate_number) . ' ' . $vote->candidate->name : '-' }}
                            @if($vote->candidate && $vote->candidate->category)
                                <span style="color: #64748b;">({{ $vote->candidate->category->name }})</span>
                            @endif
                        </td>
                        <td class="center">{{ $method }}</td>
                        <td class="num">+{{ number_format($vote->quantity, 0, ',', '.') }}</td>
                        <td class="num">Rp {{ number_format($vote->amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="center">Belum ada suara sah yang masuk.</td>
                    </tr>
                @endforelse
                <tr class="total-row">
                    <td colspan="5" class="num">TOTAL</td>
                    <td class="num">{{ number_format($totalVotes, 0, ',', '.') }}</td>
                    <td class="num">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="report-footer">
            <span>Dokumen ini dihasilkan otomatis oleh sistem <strong>eVoters.id</strong>.</span>
            <span>Validasi Real-Time &bull; {{ now()->format('d/m/Y H:i:s') }} WIB</span>
        </div>
    </div>

    <script>
        if (new URLSearchParams(window.location.search).get('autoprint') === '1') {
            window.addEventListener('load', () => setTimeout(() => window.print(), 250));
        }
    </script>
</body>
</html>
