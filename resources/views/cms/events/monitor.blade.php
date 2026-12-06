@extends('layouts.cms')

@section('title', 'Dashboard Event — ' . $event->title)
@section('page_title', 'Dashboard Event')

@section('topbar_extra')
    <div class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-[#162750] font-mono">
        <i class="fa-solid fa-wallet text-gold-600 text-[11px]"></i>
        <span>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
    </div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Event Greeting Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="min-w-0">
            <div class="flex items-center gap-2.5 flex-wrap">
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    {{ $event->title }}
                </h2>
                @if($event->status === 'active')
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold uppercase">Aktif</span>
                @elseif($event->status === 'paused')
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-extrabold uppercase">Jeda</span>
                @elseif($event->status === 'closed')
                    <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-extrabold uppercase">Selesai</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-extrabold uppercase">Draft</span>
                @endif
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pantau uang masuk, riwayat pemilih, dan perolehan suara event Anda secara real-time.
            </p>
        </div>
    </div>

    <!-- Top Row: 1 Hero Revenue Card + 3 Metric Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">

        <!-- Hero Card: Total Uang Masuk -->
        <div class="lg:col-span-5 rounded-2xl bg-gradient-to-br from-[#1a2e5c] via-[#15254d] to-[#0f1c3b] text-white p-6 relative overflow-hidden flex flex-col justify-between min-h-[178px] shadow-sm">
            <div class="absolute -right-10 -bottom-12 w-44 h-44 rounded-full bg-white/[0.06] pointer-events-none"></div>
            <div class="absolute -right-2 -bottom-4 w-28 h-28 rounded-full bg-gold-400/[0.12] pointer-events-none"></div>

            <div class="relative z-10 space-y-2">
                <div class="flex items-center gap-2 text-xs font-medium text-white/80">
                    <span>Total Uang Masuk</span>
                    <button type="button" onclick="toggleEventRevenue()" aria-label="Sembunyikan atau tampilkan nominal" class="text-white/70 hover:text-white transition-colors cursor-pointer">
                        <i id="event-revenue-eye" class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>

                <div id="event-revenue-value" data-raw="Rp {{ number_format($totalRevenue, 0, ',', '.') }}" class="text-3xl font-extrabold tracking-tight font-mono">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>

                <p class="text-[11px] text-white/65">
                    @if($event->price > 0)
                        Tarif Rp {{ number_format($event->price, 0, ',', '.') }} / suara &bull; {{ number_format($totalVotes, 0, ',', '.') }} suara sah
                    @else
                        Event Gratis &bull; {{ number_format($totalVotes, 0, ',', '.') }} suara sah
                    @endif
                </p>
            </div>

            <div class="relative z-10 flex flex-wrap items-center gap-2.5 pt-4">
                <a href="{{ route('cms.events.results', $event->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-[#162750] text-xs font-bold shadow-xs transition-colors">
                    <i class="fa-solid fa-chart-simple text-[11px] text-gold-600"></i>
                    <span>Hasil Voting</span>
                </a>
                <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/15 hover:bg-white/20 text-white border border-white/15 text-xs font-semibold transition-colors cursor-pointer">
                    <i class="fa-solid fa-rotate-right text-[11px] text-gold-300"></i>
                    <span>Muat Ulang</span>
                </button>
            </div>
        </div>

        <!-- 3 Compact Metric Cards -->
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-slate-500">Uang masuk bulan ini</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-emerald-600 font-mono truncate">
                        Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}
                    </p>
                </div>
                <div class="space-y-2 pt-5">
                    <div class="h-0.5 w-full rounded-full bg-emerald-500/80"></div>
                    <p class="text-[11px] text-slate-400 font-medium">
                        {{ number_format($votesThisMonth, 0, ',', '.') }} suara bulan ini
                    </p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-slate-500">Total suara sah</p>
                    <p class="text-2xl font-extrabold text-[#162750] font-mono">
                        {{ number_format($totalVotes, 0, ',', '.') }}
                    </p>
                </div>
                <div class="space-y-2 pt-5">
                    <div class="border-t-2 border-dashed border-[#162750]/45 w-full"></div>
                    <p class="text-[11px] text-slate-400 font-medium">
                        Dari {{ number_format($totalVoters, 0, ',', '.') }} transaksi berhasil
                    </p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-slate-500">Kandidat &amp; Kategori</p>
                    <p class="text-2xl font-extrabold text-gold-700 font-mono">
                        {{ $event->candidates->count() }}
                    </p>
                </div>
                <div class="space-y-2 pt-5">
                    <div class="h-0.5 w-full rounded-full bg-gold-500/85"></div>
                    <p class="text-[11px] text-slate-400 font-medium">
                        {{ $event->categories->count() }} kategori terdaftar
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Voter & Revenue Table (Left) + Chart & Standings Preview (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- Left (8 cols): Uang Masuk & Siapa yang Voting -->
        <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
            <div class="px-6 py-4 flex items-center justify-between border-b border-slate-100">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Uang Masuk &amp; Riwayat Pemilih</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Daftar pemilih beserta kandidat pilihan dan nominal pembayaran.</p>
                </div>
                <span class="text-xs font-semibold text-slate-400 font-mono">{{ $transactions->total() }} data</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] text-slate-400 font-semibold border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3">Pemilih</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Nominal / Suara</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($transactions as $vote)
                            @php
                                $voterDisplay = $vote->voter_name ?: 'Voter #' . substr($vote->voter_identifier, 0, 6);
                                $vParts = preg_split('/\s+/', trim($voterDisplay));
                                $vInit = strtoupper(
                                    count($vParts) >= 2
                                        ? substr($vParts[0], 0, 1) . substr($vParts[1], 0, 1)
                                        : substr($voterDisplay, 0, 2)
                                );
                                $methodLabel = $vote->amount > 0
                                    ? 'QRIS'
                                    : ($event->voting_type === 'public_email' ? 'OTP' : 'TOKEN');
                                $timestamp = $vote->voted_at ?? $vote->created_at;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-9 h-9 rounded-full bg-slate-100 text-[#162750] font-bold text-[11px] flex items-center justify-center flex-shrink-0">
                                            {{ $vInit }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 truncate max-w-[200px]">{{ $voterDisplay }}</p>
                                            <p class="text-[11px] text-slate-400 truncate max-w-[240px]">
                                                Memilih
                                                <strong class="text-slate-600">
                                                    {{ $vote->candidate ? '#' . sprintf('%02d', $vote->candidate->candidate_number) . ' ' . $vote->candidate->name : '-' }}
                                                </strong>
                                                @if($vote->candidate && $vote->candidate->category)
                                                    &bull; {{ $vote->candidate->category->name }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-bold text-[10px] tracking-wide">
                                        {{ $methodLabel }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="text-slate-700 font-medium block">{{ $timestamp->format('d/m/Y') }}</span>
                                    <span class="text-[11px] text-slate-400">{{ $timestamp->format('H:i') }} WIB</span>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap font-mono">
                                    @if($vote->amount > 0)
                                        <span class="font-bold {{ $vote->payment_status === 'completed' ? 'text-emerald-600' : 'text-rose-600' }}">
                                            Rp {{ number_format($vote->amount, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] text-slate-400 block">+{{ number_format($vote->quantity, 0, ',', '.') }} suara</span>
                                    @else
                                        <span class="font-bold text-[#162750]">+{{ number_format($vote->quantity, 0, ',', '.') }} suara</span>
                                        <span class="text-[10px] text-slate-400 block">Gratis</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if($vote->payment_status === 'completed')
                                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[10px]">
                                            Berhasil
                                        </span>
                                    @elseif($vote->payment_status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 font-bold text-[10px]">
                                            Pending
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-bold text-[10px]">
                                            Gagal
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada pemilih atau uang masuk untuk event ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="px-6 py-3.5 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>

        <!-- Right (4 cols): Ringkasan Suara Chart + Perolehan Kandidat -->
        <div class="lg:col-span-4 space-y-5">

            <!-- Ringkasan Suara Chart -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold text-slate-900">Ringkasan Suara</h3>
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 text-[11px] font-semibold">
                        <button type="button" id="btn-ev-chart-7d" onclick="switchEventChart('7d')" class="px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition">
                            7 Hari
                        </button>
                        <button type="button" id="btn-ev-chart-30d" onclick="switchEventChart('30d')" class="px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition">
                            30 Hari
                        </button>
                    </div>
                </div>

                <div class="relative h-44 w-full">
                    <canvas id="eventVotesChart"></canvas>
                </div>
            </div>

            <!-- Perolehan Kandidat (Read-Only Preview) -->
            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Perolehan Kandidat</h3>
                    <a href="{{ route('cms.events.results', $event->id) }}" class="text-xs font-bold text-[#162750] hover:text-gold-700 inline-flex items-center gap-1">
                        <span>Detail</span>
                        <i class="fa-solid fa-chevron-right text-[9px]"></i>
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($rankedCandidates->take(6) as $idx => $candidate)
                        @php
                            $cVotes = (int) ($candidate->votes_sum_quantity ?? 0);
                            $cPct = $totalVotes > 0 ? round(($cVotes / $totalVotes) * 100, 1) : 0;
                        @endphp
                        <div class="px-5 py-3 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-6 h-6 rounded-md flex items-center justify-center text-[11px] font-bold flex-shrink-0 {{ $idx === 0 && $cVotes > 0 ? 'bg-gold-500 text-white' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $idx + 1 }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ $candidate->name }}</p>
                                        @if($candidate->category)
                                            <p class="text-[10px] text-gold-700 font-semibold truncate">{{ $candidate->category->name }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right font-mono flex-shrink-0">
                                    <span class="text-xs font-extrabold text-slate-900">{{ number_format($cVotes, 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-slate-400 block">{{ $cPct }}%</span>
                                </div>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full {{ $idx === 0 ? 'bg-gold-500' : 'bg-[#162750]/75' }}" style="width: {{ $cPct }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada kandidat terdaftar.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const evChart7d = @json($chart7d);
    const evChart30d = @json($chart30d);
    let evChartInstance = null;

    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('eventVotesChart');
        if (!canvas || typeof Chart === 'undefined') return;

        evChartInstance = new Chart(canvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: evChart7d.labels,
                datasets: [{
                    label: 'Suara Sah',
                    data: evChart7d.data,
                    borderColor: '#162750',
                    backgroundColor: 'rgba(206, 146, 44, 0.14)',
                    borderWidth: 2,
                    pointRadius: 2.5,
                    pointBackgroundColor: '#b8791e',
                    fill: true,
                    tension: 0.3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#162750',
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: (ctx) => `${ctx.parsed.y.toLocaleString('id-ID')} suara`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8', font: { size: 10 }, maxTicksLimit: 7 }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(15, 23, 42, 0.05)' },
                        ticks: { color: '#94a3b8', font: { size: 10 }, precision: 0 }
                    }
                }
            }
        });
    });

    function switchEventChart(range) {
        if (!evChartInstance) return;
        const src = range === '30d' ? evChart30d : evChart7d;
        evChartInstance.data.labels = src.labels;
        evChartInstance.data.datasets[0].data = src.data;
        evChartInstance.update();

        const btn7 = document.getElementById('btn-ev-chart-7d');
        const btn30 = document.getElementById('btn-ev-chart-30d');
        if (range === '30d') {
            btn30.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
            btn7.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
        } else {
            btn7.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
            btn30.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
        }
    }

    let revHidden = false;
    function toggleEventRevenue() {
        const el = document.getElementById('event-revenue-value');
        const eye = document.getElementById('event-revenue-eye');
        if (!el || !eye) return;
        revHidden = !revHidden;
        if (revHidden) {
            el.textContent = 'Rp ••••••••';
            eye.className = 'fa-regular fa-eye-slash text-xs';
        } else {
            el.textContent = el.getAttribute('data-raw');
            eye.className = 'fa-regular fa-eye text-xs';
        }
    }
</script>
@endsection
