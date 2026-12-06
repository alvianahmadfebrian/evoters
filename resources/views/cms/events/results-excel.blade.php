<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Voting - {{ $event->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #0f172a; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 10px; text-align: left; }
        th { background-color: #162750; color: #ffffff; font-weight: bold; }
        .title { font-size: 16px; font-weight: bold; color: #162750; }
        .meta { color: #475569; font-size: 11px; }
        .section { font-size: 13px; font-weight: bold; background-color: #f1f5f9; color: #0f172a; }
        .num { text-align: right; }
        .center { text-align: center; }
        .total-row td { font-weight: bold; background-color: #fdfaf3; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="7" class="title">LAPORAN HASIL VOTING — {{ strtoupper($event->title) }}</td>
        </tr>
        <tr>
            <td colspan="7" class="meta">
                Kategori: {{ $selectedCategory ? $selectedCategory->name : 'Semua Kategori' }} |
                Dicetak: {{ now()->format('d/m/Y H:i') }} WIB |
                Platform: eVoters.id
            </td>
        </tr>
        <tr>
            <td colspan="2"><strong>Total Suara Sah</strong></td>
            <td class="num">{{ $totalVotes }}</td>
            <td colspan="2"><strong>Total Transaksi / Pemilih</strong></td>
            <td colspan="2" class="num">{{ $totalVoters }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>Total Uang Masuk (Rp)</strong></td>
            <td class="num">{{ (int) $totalRevenue }}</td>
            <td colspan="2"><strong>Tarif per Suara (Rp)</strong></td>
            <td colspan="2" class="num">{{ (int) $event->price }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td colspan="6" class="section">A. KLASEMEN PEROLEHAN KANDIDAT</td>
        </tr>
        <tr>
            <th class="center">Peringkat</th>
            <th class="center">No. Urut</th>
            <th>Nama Kandidat</th>
            <th>Kategori</th>
            <th class="num">Jumlah Suara</th>
            <th class="num">Persentase (%)</th>
        </tr>
        @forelse($candidates as $idx => $candidate)
            @php
                $votesQty = (int) ($candidate->votes_sum_quantity ?? 0);
                $pct = $totalVotes > 0 ? round(($votesQty / $totalVotes) * 100, 2) : 0;
            @endphp
            <tr>
                <td class="center">{{ $idx + 1 }}</td>
                <td class="center">{{ sprintf('%02d', $candidate->candidate_number) }}</td>
                <td>{{ $candidate->name }}</td>
                <td>{{ $candidate->category ? $candidate->category->name : 'Umum' }}</td>
                <td class="num">{{ $votesQty }}</td>
                <td class="num">{{ $pct }}%</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="center">Belum ada kandidat.</td>
            </tr>
        @endforelse
        <tr class="total-row">
            <td colspan="4" class="num">TOTAL SUARA SAH</td>
            <td class="num">{{ $totalVotes }}</td>
            <td class="num">{{ $totalVotes > 0 ? '100%' : '0%' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td colspan="8" class="section">B. RIWAYAT PEMILIH &amp; UANG MASUK (SUARA SAH)</td>
        </tr>
        <tr>
            <th class="center">No</th>
            <th>Waktu</th>
            <th>Nama Pemilih</th>
            <th>Kandidat Pilihan</th>
            <th>Kategori</th>
            <th class="center">Metode</th>
            <th class="num">Jumlah Suara</th>
            <th class="num">Nominal (Rp)</th>
        </tr>
        @forelse($votes as $i => $vote)
            @php
                $vName = $vote->voter_name ?: 'Voter #' . substr($vote->voter_identifier, 0, 6);
                $method = $vote->amount > 0 ? 'QRIS' : ($event->voting_type === 'public_email' ? 'Email OTP' : 'Token');
                $ts = $vote->voted_at ?? $vote->created_at;
            @endphp
            <tr>
                <td class="center">{{ $i + 1 }}</td>
                <td>{{ $ts->format('d/m/Y H:i') }}</td>
                <td>{{ $vName }}</td>
                <td>{{ $vote->candidate ? '#' . sprintf('%02d', $vote->candidate->candidate_number) . ' ' . $vote->candidate->name : '-' }}</td>
                <td>{{ $vote->candidate && $vote->candidate->category ? $vote->candidate->category->name : 'Umum' }}</td>
                <td class="center">{{ $method }}</td>
                <td class="num">{{ (int) $vote->quantity }}</td>
                <td class="num">{{ (int) $vote->amount }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="center">Belum ada suara sah yang masuk.</td>
            </tr>
        @endforelse
        <tr class="total-row">
            <td colspan="6" class="num">TOTAL</td>
            <td class="num">{{ $totalVotes }}</td>
            <td class="num">{{ (int) $totalRevenue }}</td>
        </tr>
    </table>
</body>
</html>
