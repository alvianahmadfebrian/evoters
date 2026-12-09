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
                        <th class="px-6 py-3.5 text-right">Status</th>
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

                            <!-- Status Pill (iPaymu style) -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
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
</script>
@endsection
