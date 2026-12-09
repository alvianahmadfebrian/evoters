@extends('layouts.cms')

@section('title', 'Dashboard — eVoters.id Admin')
@section('page_title', 'Dashboard')

@section('topbar_extra')
    @php
        $displayBalance = $stats['ipaymu_balance'] ?? $stats['total_revenue'] ?? 0;
    @endphp
    <a href="https://my.ipaymu.com" target="_blank" class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-xs font-bold text-[#162750] font-mono transition-colors">
        <i class="fa-solid fa-wallet text-gold-600 text-[11px]"></i>
        <span>Rp {{ number_format($displayBalance, 0, ',', '.') }}</span>
    </a>
@endsection

@section('content')
@php
    $heroNominal = $stats['ipaymu_balance'] ?? $stats['total_revenue'] ?? 0;
    $heroLabel = isset($stats['ipaymu_balance']) && $stats['ipaymu_balance'] !== null ? 'Saldo Merchant' : 'Total Pendapatan QRIS';
    $tokenRate = $stats['total_tokens'] > 0 ? round(($stats['used_tokens'] / $stats['total_tokens']) * 100, 1) : 0;
@endphp

<div class="space-y-6">

    <!-- Greeting Header (matching iPaymu reference) -->
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
            Selamat datang, {{ auth()->user()->name ?? 'Administrator' }} 👋
        </h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Pantau performa pemilihan, perolehan suara, dan transaksi QRIS Anda.
        </p>
    </div>

    <!-- Top Row: 1 Hero Brand Card + 3 Metric Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">

        <!-- Hero Card (Deep Executive Navy + Gold Accent) -->
        <div class="lg:col-span-5 rounded-2xl bg-gradient-to-br from-[#1a2e5c] via-[#15254d] to-[#0f1c3b] text-white p-6 relative overflow-hidden flex flex-col justify-between min-h-[178px] shadow-sm">
            <!-- Subtle decorative circle rings like reference -->
            <div class="absolute -right-10 -bottom-12 w-44 h-44 rounded-full bg-white/[0.06] pointer-events-none"></div>
            <div class="absolute -right-2 -bottom-4 w-28 h-28 rounded-full bg-gold-400/[0.12] pointer-events-none"></div>

            <div class="relative z-10 space-y-2">
                <div class="flex items-center gap-2 text-xs font-medium text-white/80">
                    <span>{{ $heroLabel }}</span>
                    <button type="button" onclick="toggleHeroBalance()" aria-label="Sembunyikan atau tampilkan nominal" class="text-white/70 hover:text-white transition-colors cursor-pointer">
                        <i id="hero-balance-eye" class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>

                <div id="hero-balance-value" data-raw="Rp {{ number_format($heroNominal, 0, ',', '.') }}" class="text-3xl font-extrabold tracking-tight font-mono">
                    Rp {{ number_format($heroNominal, 0, ',', '.') }}
                </div>
            </div>

            <div class="relative z-10 pt-5 space-y-1">
                <p class="text-[11px] font-medium text-white/65">
                    Akumulasi seluruh transaksi voting terverifikasi
                </p>
                @if(($stats['total_fee'] ?? 0) > 0)
                    <p class="text-[11px] font-mono text-gold-300/90">
                        Bersih Rp {{ number_format($stats['net_revenue'], 0, ',', '.') }} &bull; Biaya iPaymu Rp {{ number_format($stats['total_fee'], 0, ',', '.') }}
                    </p>
                @endif
            </div>
        </div>

        <!-- 3 Compact Metric Cards -->
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Card 1: Suara Bulan Ini -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-slate-500">Suara bulan ini</p>
                    <p class="text-2xl font-extrabold text-emerald-600 font-mono">
                        {{ number_format($stats['votes_this_month'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="space-y-2 pt-5">
                    <div class="h-0.5 w-full rounded-full bg-emerald-500/80"></div>
                    <p class="text-[11px] text-slate-400 font-medium">
                        Total {{ number_format($stats['total_votes'], 0, ',', '.') }} suara sah
                    </p>
                </div>
            </div>

            <!-- Card 2: Event Aktif -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-slate-500">Event aktif</p>
                    <p class="text-2xl font-extrabold text-[#162750] font-mono">
                        {{ number_format($stats['active_events'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="space-y-2 pt-5">
                    <div class="border-t-2 border-dashed border-[#162750]/45 w-full"></div>
                    <p class="text-[11px] text-slate-400 font-medium">
                        Dari {{ $stats['total_events'] }} total event &bull; {{ $stats['total_candidates'] }} kandidat
                    </p>
                </div>
            </div>

            <!-- Card 3: Serapan Token -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between shadow-2xs">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-slate-500">Serapan token</p>
                    <p class="text-2xl font-extrabold text-gold-700 font-mono">
                        {{ number_format($tokenRate, 1, ',', '.') }}%
                    </p>
                </div>
                <div class="space-y-2 pt-5">
                    <div class="h-0.5 w-full rounded-full bg-gold-500/85"></div>
                    <p class="text-[11px] text-slate-400 font-medium">
                        {{ $stats['used_tokens'] }} / {{ $stats['total_tokens'] }} token terpakai
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Recent Transactions/Votes Table + Right Chart & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- Left (8 cols): Transaksi & Suara Terbaru -->
        <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
            <div class="px-6 py-4 flex items-center justify-between border-b border-slate-100">
                <h3 class="text-sm sm:text-base font-bold text-slate-900">Suara &amp; Transaksi Terbaru</h3>
                <a href="{{ route('cms.transactions.index') }}" class="text-xs font-bold text-[#162750] hover:text-gold-700 inline-flex items-center gap-1 transition-colors">
                    <span>Lihat semua</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] text-slate-400 font-semibold border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3">Pemilih / Kandidat</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Nominal / Suara</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentVotes as $vote)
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
                                    : ($vote->event && $vote->event->voting_type === 'public_email' ? 'OTP' : 'TOKEN');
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
                                            <p class="text-[11px] text-slate-400 truncate max-w-[220px]">
                                                {{ $vote->candidate ? '#' . sprintf('%02d', $vote->candidate->candidate_number) . ' ' . $vote->candidate->name : '-' }}
                                                @if($vote->event)
                                                    &bull; {{ $vote->event->title }}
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
                                        <span class="font-bold {{ $vote->payment_status === 'completed' ? 'text-emerald-600' : 'text-slate-900' }}">
                                            Rp {{ number_format($vote->amount, 0, ',', '.') }}
                                        </span>
                                        @if((float) ($vote->ipaymu_fee ?? 0) > 0)
                                            <span class="text-[10px] font-semibold text-rose-500 block">Biaya Rp {{ number_format($vote->ipaymu_fee, 0, ',', '.') }}</span>
                                        @endif
                                        <span class="text-[10px] font-sans text-slate-400 block">+{{ $vote->quantity }} suara</span>
                                    @else
                                        <span class="font-bold text-[#162750]">+{{ $vote->quantity }} suara</span>
                                        <span class="text-[10px] text-slate-400 block">Gratis</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if($vote->is_locked)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 font-bold text-[10px]">
                                            <i class="fa-solid fa-lock text-[9px]"></i>
                                            <span>Locked</span>
                                        </span>
                                    @elseif($vote->payment_status === 'completed')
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
                                    Belum ada transaksi atau suara masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right (4 cols): Ringkasan Suara Chart + Aksi Cepat -->
        <div class="lg:col-span-4 space-y-5">

            <!-- Ringkasan Suara Chart Card -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold text-slate-900">Ringkasan Suara</h3>
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 text-[11px] font-semibold">
                        <button type="button" id="btn-chart-7d" onclick="switchVotesChart('7d')" class="px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition">
                            7 Hari
                        </button>
                        <button type="button" id="btn-chart-30d" onclick="switchVotesChart('30d')" class="px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition">
                            30 Hari
                        </button>
                    </div>
                </div>

                <div class="relative h-44 w-full">
                    <canvas id="dashboardVotesChart"></canvas>
                </div>
            </div>

            <!-- Aksi Cepat Card -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs space-y-3">
                <h3 class="text-sm font-bold text-slate-900">Aksi Cepat</h3>

                <div class="space-y-2.5">
                    <a href="{{ route('cms.events.create') }}" class="flex items-center gap-3.5 p-3 rounded-xl border border-slate-200/80 hover:border-gold-300 hover:bg-gold-50/40 transition-colors group">
                        <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-plus"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900">Buat Event Baru</p>
                            <p class="text-[11px] text-slate-500">Siapkan pemilihan &amp; kategori</p>
                        </div>
                    </a>

                    <a href="{{ route('cms.events.index') }}" class="flex items-center gap-3.5 p-3 rounded-xl border border-slate-200/80 hover:border-gold-300 hover:bg-gold-50/40 transition-colors group">
                        <span class="w-10 h-10 rounded-xl bg-gold-50 text-gold-700 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900">Kelola Event &amp; Akun Panitia</p>
                            <p class="text-[11px] text-slate-500">Atur kandidat, token &amp; kategori</p>
                        </div>
                    </a>

                    <a href="{{ route('cms.articles.create') }}" class="flex items-center gap-3.5 p-3 rounded-xl border border-slate-200/80 hover:border-gold-300 hover:bg-gold-50/40 transition-colors group">
                        <span class="w-10 h-10 rounded-xl bg-sapphire-50 text-sapphire-700 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-pen-nib"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900">Tulis Berita</p>
                            <p class="text-[11px] text-slate-500">Publikasi informasi &amp; panduan</p>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartData7d = @json($chart7d);
    const chartData30d = @json($chart30d);
    let votesChartInstance = null;

    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('dashboardVotesChart');
        if (!canvas || typeof Chart === 'undefined') return;

        votesChartInstance = new Chart(canvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: chartData7d.labels,
                datasets: [{
                    label: 'Suara Sah',
                    data: chartData7d.data,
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

    function switchVotesChart(range) {
        if (!votesChartInstance) return;
        const src = range === '30d' ? chartData30d : chartData7d;
        votesChartInstance.data.labels = src.labels;
        votesChartInstance.data.datasets[0].data = src.data;
        votesChartInstance.update();

        const btn7 = document.getElementById('btn-chart-7d');
        const btn30 = document.getElementById('btn-chart-30d');
        if (range === '30d') {
            btn30.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
            btn7.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
        } else {
            btn7.className = 'px-2.5 py-1 rounded-md bg-white text-[#162750] shadow-2xs cursor-pointer transition';
            btn30.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 cursor-pointer transition';
        }
    }

    let balanceHidden = false;
    function toggleHeroBalance() {
        const el = document.getElementById('hero-balance-value');
        const eye = document.getElementById('hero-balance-eye');
        if (!el || !eye) return;
        balanceHidden = !balanceHidden;
        if (balanceHidden) {
            el.textContent = 'Rp ••••••••';
            eye.className = 'fa-regular fa-eye-slash text-xs';
        } else {
            el.textContent = el.getAttribute('data-raw');
            eye.className = 'fa-regular fa-eye text-xs';
        }
    }
</script>
@endsection
