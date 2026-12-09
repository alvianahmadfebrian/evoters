@extends('layouts.cms')

@section('title', 'List Transaksi & Suara — eVoters CMS')
@section('page_title', 'List Transaksi & Suara')

@section('content')
<div class="space-y-6">

    <!-- Top Header & iPaymu Sync Button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-base sm:text-lg font-extrabold text-slate-950">Riwayat Transaksi &amp; Status iPaymu</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pantau status Berhasil, Menunggu Pembayaran, Gagal, dan transaksi Locked dari iPaymu.</p>
        </div>
        <form action="{{ route('cms.transactions.sync') }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#162750] hover:bg-[#1e3468] text-white text-xs font-bold inline-flex items-center gap-2 transition-colors cursor-pointer">
                <i class="fa-solid fa-arrows-rotate text-[11px] text-gold-300"></i>
                <span>Sinkronisasi Status iPaymu</span>
            </button>
        </form>
    </div>

    <!-- Summary KPI Strip (iPaymu Statistik Style) -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Berhasil</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-check"></i>
                </span>
            </div>
            <p class="text-base sm:text-lg font-extrabold text-emerald-600 font-mono truncate">
                Rp {{ number_format($summary['completed_amount'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 font-medium">
                {{ number_format($summary['completed_trx'], 0, ',', '.') }} trx &bull; {{ number_format($summary['completed_votes'], 0, ',', '.') }} suara
            </p>
            @if(($summary['completed_fee'] ?? 0) > 0)
                <p class="text-[10px] font-mono font-semibold text-rose-500">
                    Biaya Rp {{ number_format($summary['completed_fee'], 0, ',', '.') }}
                </p>
                <p class="text-[10px] font-mono font-bold text-slate-600">
                    Bersih Rp {{ number_format($summary['completed_net'], 0, ',', '.') }}
                </p>
            @endif
        </div>

        <a href="{{ route('cms.transactions.index', array_merge(request()->except('page'), ['status' => 'locked'])) }}" class="bg-white border border-purple-200/80 hover:border-purple-400 rounded-2xl p-4 shadow-2xs space-y-1.5 transition-colors block">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-purple-600 uppercase tracking-wider">Locked (iPaymu)</span>
                <span class="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-lock"></i>
                </span>
            </div>
            <p class="text-base sm:text-lg font-extrabold text-purple-700 font-mono truncate">
                Rp {{ number_format($summary['locked_amount'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 font-medium">
                {{ number_format($summary['locked_trx'], 0, ',', '.') }} transaksi ditahan
            </p>
            @if(($summary['locked_fee'] ?? 0) > 0)
                <p class="text-[10px] font-mono font-semibold text-rose-500">
                    Biaya Rp {{ number_format($summary['locked_fee'], 0, ',', '.') }}
                </p>
                <p class="text-[10px] font-mono font-bold text-purple-700/80">
                    Bersih Rp {{ number_format($summary['locked_net'], 0, ',', '.') }}
                </p>
            @endif
        </a>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pending</span>
                <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xs">
                    <i class="fa-regular fa-clock"></i>
                </span>
            </div>
            <p class="text-base sm:text-lg font-extrabold text-amber-600 font-mono truncate">
                Rp {{ number_format($summary['pending_amount'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 font-medium">
                {{ number_format($summary['pending_trx'], 0, ',', '.') }} menunggu bayar
            </p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Transaksi</span>
                <span class="w-7 h-7 rounded-lg bg-[#162750]/10 text-[#162750] flex items-center justify-center text-xs">
                    <i class="fa-solid fa-receipt"></i>
                </span>
            </div>
            <p class="text-base sm:text-lg font-extrabold text-[#162750] font-mono">
                {{ number_format($summary['total_trx'], 0, ',', '.') }}
            </p>
            @php
                $successRate = $summary['total_trx'] > 0 ? round(($summary['completed_trx'] / $summary['total_trx']) * 100, 1) : 0;
            @endphp
            <p class="text-[11px] text-slate-400 font-medium">
                Keberhasilan {{ $successRate }}%
            </p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs space-y-1.5 col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Gagal / Expired</span>
                <span class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-xmark"></i>
                </span>
            </div>
            <p class="text-base sm:text-lg font-extrabold text-rose-600 font-mono">
                {{ number_format($summary['failed_trx'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 font-medium">
                Tidak selesai
            </p>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-2xs">
        <form action="{{ route('cms.transactions.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-4 space-y-1">
                <label class="block text-[11px] font-bold text-slate-500">Cari Transaksi</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Ref EV-VOTE-..., nama pemilih, atau tim..."
                        class="w-full pl-8 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-gold-500 focus:outline-none"
                    >
                </div>
            </div>

            <div class="lg:col-span-2 space-y-1">
                <label class="block text-[11px] font-bold text-slate-500">Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-800 focus:bg-white focus:border-gold-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="locked" {{ request('status') === 'locked' ? 'selected' : '' }}>Locked (iPaymu)</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Berhasil</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal / Expired</option>
                </select>
            </div>

            <div class="lg:col-span-2 space-y-1">
                <label class="block text-[11px] font-bold text-slate-500">Event</label>
                <select name="event_id" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-800 focus:bg-white focus:border-gold-500 focus:outline-none">
                    <option value="">Semua Event</option>
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ (string) request('event_id') === (string) $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 space-y-1">
                <label class="block text-[11px] font-bold text-slate-500">Tampilkan</label>
                <select name="per_page" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-800 focus:bg-white focus:border-gold-500 focus:outline-none">
                    @foreach([15, 25, 50, 100] as $pp)
                        <option value="{{ $pp }}" {{ $perPage === $pp ? 'selected' : '' }}>{{ $pp }} / halaman</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-[#162750] hover:bg-[#1e3468] text-white text-xs font-bold transition-colors cursor-pointer">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status', 'event_id', 'date_from', 'date_to']))
                    <a href="{{ route('cms.transactions.index') }}" class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- iPaymu-Style Transactions List -->
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[11px] text-slate-400 uppercase tracking-wider bg-slate-50/80 border-b border-slate-100 font-bold">
                    <tr>
                        <th class="px-6 py-3.5">ID &amp; Referensi</th>
                        <th class="px-4 py-3.5">Nominal / Suara</th>
                        <th class="px-4 py-3.5">Metode</th>
                        <th class="px-4 py-3.5">Pemilih &amp; Tim</th>
                        <th class="px-6 py-3.5 text-right">Status &amp; Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $tx)
                        @php
                            $voterDisplay = $tx->voter_name ?: 'Pendukung Anonim';
                            $methodLabel = $tx->amount > 0
                                ? 'QRIS'
                                : ($tx->event && $tx->event->voting_type === 'public_email' ? 'OTP' : 'TOKEN');
                            $ts = $tx->voted_at ?? $tx->created_at;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- ID, Ref + Copy, Timestamp (exact iPaymu left column style) -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-extrabold font-mono text-slate-900 text-[13px]">#{{ $tx->ipaymu_trx_id ?: $tx->id }}</span>
                                    @if($tx->payment_ref)
                                        <button
                                            type="button"
                                            data-ref="{{ $tx->payment_ref }}"
                                            onclick="copyTxRef(this)"
                                            title="Salin Referensi"
                                            class="text-slate-400 hover:text-[#162750] transition-colors cursor-pointer px-1"
                                        >
                                            <i class="fa-regular fa-copy text-[11px]"></i>
                                        </button>
                                    @endif
                                </div>
                                @if($tx->payment_ref)
                                    <p class="text-[11px] font-mono text-slate-400 mt-0.5">Ref: {{ $tx->payment_ref }}</p>
                                @endif
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $ts->format('d M Y') }} &bull; {{ $ts->format('H:i') }} WIB
                                </p>
                            </td>

                            <!-- Amount, iPaymu Fee & Votes -->
                            <td class="px-4 py-4 whitespace-nowrap font-mono">
                                @if($tx->amount > 0)
                                    <p class="text-[13px] font-extrabold {{ $tx->payment_status === 'completed' ? 'text-emerald-600' : 'text-slate-900' }}">
                                        Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                    </p>
                                    @if((float) ($tx->ipaymu_fee ?? 0) > 0)
                                        <p class="text-[11px] font-semibold text-rose-500 mt-0.5">
                                            Biaya Rp {{ number_format($tx->ipaymu_fee, 0, ',', '.') }}
                                        </p>
                                    @endif
                                    <p class="text-[11px] font-sans font-semibold text-gold-700 mt-0.5">
                                        +{{ number_format($tx->quantity, 0, ',', '.') }} suara
                                    </p>
                                @else
                                    <p class="text-[13px] font-extrabold text-[#162750]">
                                        +{{ number_format($tx->quantity, 0, ',', '.') }} suara
                                    </p>
                                    <p class="text-[11px] font-sans text-slate-400 mt-0.5">Gratis</p>
                                @endif
                            </td>

                            <!-- Method -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="font-extrabold text-slate-800 tracking-wide">{{ $methodLabel }}</span>
                            </td>

                            <!-- Voter & Candidate -->
                            <td class="px-4 py-4">
                                <p class="font-extrabold text-slate-900 text-[13px] truncate max-w-[260px]">
                                    {{ $voterDisplay }}
                                </p>
                                <p class="text-[11px] text-slate-500 truncate max-w-[300px] mt-0.5">
                                    @if($tx->candidate)
                                        <span class="font-mono font-bold text-[#162750]">#{{ sprintf('%02d', $tx->candidate->candidate_number) }}</span>
                                        {{ $tx->candidate->name }}
                                        @if($tx->candidate->category)
                                            <span class="text-slate-400">&bull; {{ $tx->candidate->category->name }}</span>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </p>
                            </td>

                            <!-- Status Pill & Download PNG Invoice -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if($tx->is_locked)
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-purple-50 text-purple-700 border border-purple-200/80 font-bold text-[11px]">
                                            <i class="fa-solid fa-lock text-[9px]"></i>
                                            <span>Locked</span>
                                        </span>
                                    @elseif($tx->payment_status === 'completed')
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-[11px]">
                                            Berhasil
                                        </span>
                                    @elseif($tx->payment_status === 'pending')
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg bg-amber-50 text-amber-700 font-bold text-[11px]">
                                            Menunggu Pembayaran
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px]">
                                            Gagal / Expired
                                        </span>
                                    @endif

                                    <button
                                        type="button"
                                        onclick="downloadTransactionPng(this)"
                                        data-trx-id="{{ $tx->ipaymu_trx_id ?: $tx->id }}"
                                        data-ref="{{ $tx->payment_ref ?: ('VOTE-' . $tx->id) }}"
                                        data-date="{{ $ts->format('d M Y, H:i') }} WIB"
                                        data-amount="{{ (float) $tx->amount }}"
                                        data-fee="{{ (float) ($tx->ipaymu_fee ?? 0) }}"
                                        data-qty="{{ (int) $tx->quantity }}"
                                        data-unit-price="{{ $tx->event ? (float) $tx->event->price : 0 }}"
                                        data-method="{{ $methodLabel }}"
                                        data-voter="{{ $voterDisplay }}"
                                        data-event="{{ $tx->event ? $tx->event->title : 'Event e-Voters.id' }}"
                                        data-candidate="{{ $tx->candidate ? '#' . sprintf('%02d', $tx->candidate->candidate_number) . ' ' . $tx->candidate->name : '-' }}"
                                        data-category="{{ $tx->candidate && $tx->candidate->category ? $tx->candidate->category->name : '-' }}"
                                        data-status="{{ $tx->payment_status }}"
                                        data-locked="{{ $tx->is_locked ? '1' : '0' }}"
                                        title="Unduh Bukti Transaksi (PNG)"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#162750] text-slate-600 hover:text-white font-bold text-[11px] transition-colors cursor-pointer"
                                    >
                                        <i class="fa-solid fa-download text-[10px]"></i>
                                        <span>PNG</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center text-slate-400">
                                Tidak ada transaksi yang cocok dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- iPaymu-Style Pagination Footer -->
        <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                Menampilkan
                <strong class="text-slate-900">{{ $transactions->firstItem() ?? 0 }}&ndash;{{ $transactions->lastItem() ?? 0 }}</strong>
                dari
                <strong class="text-slate-900">{{ number_format($transactions->total(), 0, ',', '.') }}</strong> transaksi
            </div>

            @if($transactions->hasPages())
                <div class="flex items-center gap-2">
                    @if($transactions->onFirstPage())
                        <span class="px-3.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-400 font-semibold cursor-not-allowed">
                            &laquo; Sebelumnya
                        </span>
                    @else
                        <a href="{{ $transactions->previousPageUrl() }}" class="px-3.5 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-bold transition-colors">
                            &laquo; Sebelumnya
                        </a>
                    @endif

                    <span class="px-2.5 py-1.5 font-mono text-[11px] font-bold text-slate-600">
                        Hal {{ $transactions->currentPage() }} / {{ $transactions->lastPage() }}
                    </span>

                    @if($transactions->hasMorePages())
                        <a href="{{ $transactions->nextPageUrl() }}" class="px-3.5 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-bold transition-colors">
                            Berikutnya &raquo;
                        </a>
                    @else
                        <span class="px-3.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-400 font-semibold cursor-not-allowed">
                            Berikutnya &raquo;
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function copyTxRef(btn) {
        const ref = btn.dataset.ref || '';
        if (!ref) return;
        const done = () => {
            if (window.showAppToast) {
                window.showAppToast(`Ref ${ref} berhasil disalin!`, 'success');
            }
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(ref).then(done);
        }
    }

    function formatIdr(val) {
        return 'Rp ' + Math.round(Number(val) || 0).toLocaleString('id-ID');
    }

    function drawRoundedRect(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + w - r, y);
        ctx.quadraticCurveTo(x + w, y, x + w, y + r);
        ctx.lineTo(x + w, y + h - r);
        ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
        ctx.lineTo(x + r, y + h);
        ctx.quadraticCurveTo(x, y + h, x, y + h - r);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();
    }

    function wrapCanvasText(ctx, text, maxWidth) {
        const words = String(text || '-').split(/\s+/);
        const lines = [];
        let line = '';
        for (const word of words) {
            const test = line ? line + ' ' + word : word;
            if (ctx.measureText(test).width > maxWidth && line) {
                lines.push(line);
                line = word;
            } else {
                line = test;
            }
        }
        if (line) lines.push(line);
        return lines;
    }

    let cachedEvotersLogo = null;
    function loadEvotersLogo() {
        return new Promise((resolve) => {
            if (cachedEvotersLogo) return resolve(cachedEvotersLogo);
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => {
                cachedEvotersLogo = img;
                resolve(img);
            };
            img.onerror = () => resolve(null);
            img.src = "{{ asset('images/logo2.png') }}?v=20261207";
        });
    }

    async function downloadTransactionPng(btn) {
        const d = btn.dataset;
        const amount = Number(d.amount || 0);
        const fee = Number(d.fee || 0);
        const net = Math.max(0, amount - fee);
        const qty = Number(d.qty || 1);
        const unitPrice = Number(d.unitPrice || 0) || (qty > 0 ? amount / qty : 0);
        const isLocked = d.locked === '1';
        const status = d.status || 'pending';

        const W = 1080;
        const H = 1360;
        const canvas = document.createElement('canvas');
        canvas.width = W;
        canvas.height = H;
        const ctx = canvas.getContext('2d');

        // Outer soft background
        ctx.fillStyle = '#f1f5f9';
        ctx.fillRect(0, 0, W, H);

        // Main white invoice card
        const cardX = 48;
        const cardY = 48;
        const cardW = W - 96;
        const cardH = H - 96;
        ctx.save();
        ctx.shadowColor = 'rgba(15, 23, 42, 0.08)';
        ctx.shadowBlur = 28;
        ctx.shadowOffsetY = 10;
        drawRoundedRect(ctx, cardX, cardY, cardW, cardH, 28);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.restore();

        // Clip inside card
        ctx.save();
        drawRoundedRect(ctx, cardX, cardY, cardW, cardH, 28);
        ctx.clip();

        // Executive Navy Header
        const headerH = 220;
        const grad = ctx.createLinearGradient(cardX, cardY, cardX + cardW, cardY + headerH);
        grad.addColorStop(0, '#1a2e5c');
        grad.addColorStop(1, '#0f1c3b');
        ctx.fillStyle = grad;
        ctx.fillRect(cardX, cardY, cardW, headerH);

        // Subtle gold accent strip
        ctx.fillStyle = '#d4af37';
        ctx.fillRect(cardX, cardY + headerH - 6, cardW, 6);

        // Logo on header left
        const logo = await loadEvotersLogo();
        if (logo) {
            const targetH = 62;
            const targetW = (logo.naturalWidth / Math.max(1, logo.naturalHeight)) * targetH;
            ctx.drawImage(logo, cardX + 52, cardY + 46, Math.min(targetW, 240), targetH);
        } else {
            ctx.fillStyle = '#ffffff';
            ctx.font = '800 34px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText('e-Voters.id', cardX + 52, cardY + 90);
        }

        ctx.fillStyle = 'rgba(255, 255, 255, 0.72)';
        ctx.font = '600 18px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText('BUKTI TRANSAKSI / INVOICE VOTING DIGITAL', cardX + 52, cardY + 148);
        ctx.fillStyle = 'rgba(255, 255, 255, 0.55)';
        ctx.font = '500 16px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText('https://e-voters.id  •  Platform E-Voting Terverifikasi', cardX + 52, cardY + 178);

        // Status badge on header right
        let badgeText = 'BERHASIL';
        let badgeBg = '#ecfdf5';
        let badgeFg = '#047857';
        if (isLocked) {
            badgeText = 'BERHASIL (LOCKED iPAYMU)';
            badgeBg = '#f3e8ff';
            badgeFg = '#7e22ce';
        } else if (status === 'pending') {
            badgeText = 'MENUNGGU PEMBAYARAN';
            badgeBg = '#fffbeb';
            badgeFg = '#b45309';
        } else if (status !== 'completed') {
            badgeText = 'GAGAL / EXPIRED';
            badgeBg = '#fff1f2';
            badgeFg = '#be123c';
        }

        ctx.font = '800 17px "Plus Jakarta Sans", system-ui, sans-serif';
        const bw = ctx.measureText(badgeText).width + 44;
        const bh = 46;
        const bx = cardX + cardW - 52 - bw;
        const by = cardY + 56;
        drawRoundedRect(ctx, bx, by, bw, bh, 12);
        ctx.fillStyle = badgeBg;
        ctx.fill();
        ctx.fillStyle = badgeFg;
        ctx.textAlign = 'center';
        ctx.fillText(badgeText, bx + bw / 2, by + 29);
        ctx.textAlign = 'left';

        // Content start
        let y = cardY + headerH + 46;
        const padX = cardX + 52;
        const innerW = cardW - 104;

        // Meta box (ID, Ref, Date, Method)
        drawRoundedRect(ctx, padX, y, innerW, 176, 18);
        ctx.fillStyle = '#f8fafc';
        ctx.fill();
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        const col2X = padX + innerW / 2 + 12;
        const drawMeta = (x, yy, label, val, mono = false) => {
            ctx.fillStyle = '#64748b';
            ctx.font = '700 14px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(label.toUpperCase(), x, yy);
            ctx.fillStyle = '#0f172a';
            ctx.font = mono
                ? '700 20px "JetBrains Mono", Consolas, monospace'
                : '700 20px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(val, x, yy + 28);
        };

        drawMeta(padX + 28, y + 36, 'ID Transaksi (iPaymu)', '#' + d.trxId, true);
        drawMeta(col2X, y + 36, 'Referensi Sistem', d.ref, true);
        drawMeta(padX + 28, y + 114, 'Waktu Transaksi', d.date, false);
        drawMeta(col2X, y + 114, 'Metode Pembayaran', d.method + ' (iPaymu Gateway)', false);

        y += 216;

        // Section: Detail Pemilih & Produk Digital
        ctx.fillStyle = '#162750';
        ctx.font = '800 17px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText('DETAIL PEMBELI & PRODUK DIGITAL', padX, y);
        y += 16;
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(padX, y);
        ctx.lineTo(padX + innerW, y);
        ctx.stroke();
        y += 34;

        const drawInfoRow = (label, value, bold = false) => {
            ctx.fillStyle = '#64748b';
            ctx.font = '600 18px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(label, padX, y);

            ctx.fillStyle = '#0f172a';
            ctx.font = (bold ? '800' : '600') + ' 19px "Plus Jakarta Sans", system-ui, sans-serif';
            const lines = wrapCanvasText(ctx, value, innerW - 260);
            ctx.textAlign = 'right';
            lines.forEach((ln, idx) => {
                ctx.fillText(ln, padX + innerW, y + idx * 26);
            });
            ctx.textAlign = 'left';
            y += Math.max(38, lines.length * 26 + 14);
        };

        drawInfoRow('Nama Pembeli / Pemilih', d.voter || 'Pendukung Anonim', true);
        drawInfoRow('Nama Event', d.event || '-', true);
        drawInfoRow('Kandidat / Tim Tujuan', d.candidate || '-', true);
        drawInfoRow('Kategori Lomba', d.category || '-', false);
        drawInfoRow('Jenis Layanan', 'Produk Digital — Pembelian Hak Suara (E-Voting)', false);
        drawInfoRow('Status Pengiriman Jasa', status === 'completed'
            ? '+' + qty.toLocaleString('id-ID') + ' Suara Sah (Terkirim otomatis ke leaderboard)'
            : qty.toLocaleString('id-ID') + ' Suara (Menunggu pelunasan)', false);

        y += 22;

        // Section: Rincian Pembayaran
        ctx.fillStyle = '#162750';
        ctx.font = '800 17px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText('RINCIAN PEMBAYARAN', padX, y);
        y += 16;
        ctx.strokeStyle = '#e2e8f0';
        ctx.beginPath();
        ctx.moveTo(padX, y);
        ctx.lineTo(padX + innerW, y);
        ctx.stroke();
        y += 34;

        const drawMoneyRow = (label, valText, color = '#0f172a', big = false) => {
            ctx.fillStyle = big ? '#0f172a' : '#475569';
            ctx.font = (big ? '800 21px' : '600 19px') + ' "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(label, padX, y);
            ctx.fillStyle = color;
            ctx.font = (big ? '800 24px' : '700 20px') + ' "JetBrains Mono", Consolas, monospace';
            ctx.textAlign = 'right';
            ctx.fillText(valText, padX + innerW, y);
            ctx.textAlign = 'left';
            y += big ? 44 : 38;
        };

        if (amount > 0) {
            drawMoneyRow('Harga Satuan Suara', formatIdr(unitPrice) + ' × ' + qty.toLocaleString('id-ID') + ' suara');
            drawMoneyRow('Total Dibayar Pembeli (Gross)', formatIdr(amount), '#059669', true);
            if (fee > 0) {
                drawMoneyRow('Potongan Biaya Layanan iPaymu', '- ' + formatIdr(fee), '#e11d48', false);
            }
        } else {
            drawMoneyRow('Total Pembayaran', 'Gratis (' + qty.toLocaleString('id-ID') + ' suara)', '#162750', true);
        }

        // Highlighted Net Total Box
        y += 8;
        drawRoundedRect(ctx, padX, y, innerW, 92, 18);
        ctx.fillStyle = '#f0fdf4';
        ctx.fill();
        ctx.strokeStyle = '#bbf7d0';
        ctx.lineWidth = 2;
        ctx.stroke();

        ctx.fillStyle = '#166534';
        ctx.font = '700 17px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText(amount > 0 && fee > 0 ? 'TOTAL BERSIH DITERIMA MERCHANT (NET)' : 'TOTAL TRANSAKSI TERCATAT', padX + 28, y + 38);
        ctx.fillStyle = '#15803d';
        ctx.font = '600 14px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText(isLocked ? 'Dana dalam status screening FDS iPaymu (transaksi sah & suara telah masuk)' : 'Tercatat otomatis pada sistem e-Voters.id & iPaymu', padX + 28, y + 66);

        ctx.fillStyle = '#065f46';
        ctx.font = '800 32px "JetBrains Mono", Consolas, monospace';
        ctx.textAlign = 'right';
        ctx.fillText(amount > 0 ? formatIdr(fee > 0 ? net : amount) : 'GRATIS', padX + innerW - 28, y + 58);
        ctx.textAlign = 'left';

        // Footer bar
        const footerY = cardY + cardH - 86;
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(padX, footerY - 18);
        ctx.lineTo(padX + innerW, footerY - 18);
        ctx.stroke();

        ctx.fillStyle = '#64748b';
        ctx.font = '500 15px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText('Dokumen ini diterbitkan secara otomatis oleh sistem e-Voters.id sebagai bukti transaksi digital yang sah.', padX, footerY + 12);
        ctx.fillStyle = '#94a3b8';
        ctx.font = '600 14px "JetBrains Mono", Consolas, monospace';
        ctx.fillText('Generated by e-Voters.id CMS  •  Ref: ' + d.ref + '  •  Trx #' + d.trxId, padX, footerY + 40);

        ctx.restore();

        // Trigger PNG download
        const safeRef = String(d.ref || d.trxId || 'transaksi').replace(/[^A-Za-z0-9_-]/g, '');
        const link = document.createElement('a');
        link.download = `Invoice-eVoters-${d.trxId}-${safeRef}.png`;
        link.href = canvas.toDataURL('image/png');
        document.body.appendChild(link);
        link.click();
        link.remove();

        if (window.showAppToast) {
            window.showAppToast(`Bukti transaksi #${d.trxId} (PNG) berhasil diunduh!`, 'success');
        }
    }
</script>
@endsection
