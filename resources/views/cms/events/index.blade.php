@extends('layouts.cms')

@section('title', 'Kelola Event Voting — eVoters CMS')
@section('page_title', 'Daftar Event Voting')

@section('content')
@php
    $collection = $events->getCollection();
    $activeCount = $collection->where('status', 'active')->count();
    $totalCandidatesPage = $collection->sum('candidates_count');
    $totalVotesPage = $collection->sum(fn($e) => (int) ($e->votes_sum_quantity ?? 0));
@endphp

<div class="space-y-6">

    <!-- Top Summary KPI Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-3 shadow-2xs">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Event</p>
                <p class="text-2xl font-extrabold text-[#162750] font-mono mt-1">{{ number_format($events->total(), 0, ',', '.') }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#162750]/10 text-[#162750] flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-calendar-check text-sm"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-3 shadow-2xs">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Sedang Aktif</p>
                <p class="text-2xl font-extrabold text-emerald-600 font-mono mt-1">{{ number_format($activeCount, 0, ',', '.') }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-bolt text-sm"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-3 shadow-2xs">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Tim / Peserta</p>
                <p class="text-2xl font-extrabold text-slate-900 font-mono mt-1">{{ number_format($totalCandidatesPage, 0, ',', '.') }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-gold-50 text-gold-700 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-users text-sm"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-3 shadow-2xs">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Suara Sah</p>
                <p class="text-2xl font-extrabold text-gold-700 font-mono mt-1">{{ number_format($totalVotesPage, 0, ',', '.') }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-gold-50 text-gold-600 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-check-to-slot text-sm"></i>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
        <!-- Toolbar -->
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-950">Manajemen Event Pemilihan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola event, kategori, tim peserta, tarif QRIS, serta pantau hasil voting.</p>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <form action="{{ route('cms.events.index') }}" method="GET" class="relative">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul event..."
                        class="w-48 sm:w-56 pl-8 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-gold-500 focus:outline-none transition-colors"
                    >
                </form>

                <a href="{{ route('cms.events.create') }}" class="btn-gold px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Buat Event Baru</span>
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-[11px] text-slate-400 uppercase tracking-wider bg-slate-50/80 border-b border-slate-100 font-bold">
                    <tr>
                        <th class="px-6 py-3.5">Event Pemilihan</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Tarif / Suara</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3.5 text-center whitespace-nowrap">Tim</th>
                        <th class="px-4 py-3.5 text-center whitespace-nowrap">Suara Sah</th>
                        <th class="px-6 py-3.5 text-right whitespace-nowrap">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($events as $event)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- Event Banner + Title + Clean Meta -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5 min-w-[260px]">
                                    <a href="{{ route('cms.events.show', $event->id) }}" class="w-14 h-12 rounded-xl bg-slate-50 border border-slate-200/80 overflow-hidden flex items-center justify-center flex-shrink-0 p-1">
                                        @if($event->banner_image)
                                            <img src="{{ asset($event->banner_image) }}" alt="{{ $event->title }}" loading="lazy" decoding="async" class="w-full h-full object-contain">
                                        @else
                                            <i class="fa-solid fa-check-to-slot text-gold-600/70 text-base"></i>
                                        @endif
                                    </a>
                                    <div class="min-w-0">
                                        <a href="{{ route('cms.events.show', $event->id) }}" class="font-extrabold text-slate-900 hover:text-gold-700 transition-colors block text-sm leading-snug line-clamp-1">
                                            {{ $event->title }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400 whitespace-nowrap">
                                            <span class="font-mono text-slate-500 truncate max-w-[210px]">/event/{{ $event->slug }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $event->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Price -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($event->price > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gold-50 border border-gold-200/70 text-gold-800 text-xs font-extrabold font-mono">
                                        Rp {{ number_format($event->price, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">
                                        Gratis
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($event->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Aktif
                                    </span>
                                @elseif($event->status === 'draft')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">
                                        Draft
                                    </span>
                                @elseif($event->status === 'paused')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80">
                                        Jeda
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/80">
                                        Ditutup
                                    </span>
                                @endif
                            </td>

                            <!-- Candidates Count -->
                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                <span class="font-extrabold font-mono text-sm text-slate-900">{{ $event->candidates_count }}</span>
                                <span class="text-[10px] text-slate-400 block">tim</span>
                            </td>

                            <!-- Votes Count -->
                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                <span class="font-extrabold font-mono text-sm text-[#162750]">{{ number_format($event->votes_sum_quantity ?? 0, 0, ',', '.') }}</span>
                                <span class="text-[10px] text-slate-400 block">suara</span>
                            </td>

                            <!-- Clean Single-Line Actions -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('cms.events.show', $event->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#162750] hover:bg-[#1e3468] text-white text-xs font-bold transition-colors whitespace-nowrap">
                                        <i class="fa-solid fa-sliders text-[10px] text-gold-300"></i>
                                        <span>Kelola</span>
                                    </a>
                                    <a href="{{ route('cms.events.results', $event->id) }}" title="Hasil & Grafik Voting" class="w-8 h-8 rounded-lg bg-gold-50 hover:bg-gold-100 border border-gold-200/80 text-gold-800 inline-flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-chart-simple text-xs"></i>
                                    </a>
                                    <a href="{{ route('event.show', $event->slug) }}" target="_blank" title="Lihat Halaman Publik" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 inline-flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                                    </a>
                                    <a href="{{ route('cms.events.edit', $event->id) }}" title="Edit Pengaturan Event" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 inline-flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>
                                    <form action="{{ route('cms.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Hapus event ini beserta seluruh kandidat, token, dan suara masuk?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Event" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition-colors cursor-pointer">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center space-y-2">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-xl">
                                    <i class="fa-regular fa-calendar-xmark"></i>
                                </div>
                                <p class="text-sm font-extrabold text-slate-900">Belum Ada Event Pemilihan</p>
                                <p class="text-xs text-slate-500">Buat event pertama Anda untuk mulai menerima voting digital.</p>
                                <div class="pt-2">
                                    <a href="{{ route('cms.events.create') }}" class="btn-gold inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold">
                                        <i class="fa-solid fa-plus text-[11px]"></i>
                                        <span>Buat Event Baru</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($events->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
