@extends('layouts.cms')

@section('title', 'Kelola Event Voting — eVoters CMS')
@section('page_title', 'Daftar Event Voting')

@section('content')
<div class="space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-slate-950">Manajemen Event Pemilihan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola status pemungutan suara, daftar kandidat, tarif QRIS, serta distribusi token.</p>
        </div>
        <a href="{{ route('cms.events.create') }}" class="btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i>
            <span>Buat Event Baru</span>
        </a>
    </div>

    <!-- Table Card -->
    <div class="surface-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-[11px] text-slate-400 uppercase tracking-wider bg-slate-50/90 border-b border-slate-100 font-extrabold">
                    <tr>
                        <th class="px-6 py-4">Event Pemilihan</th>
                        <th class="px-6 py-4">Metode</th>
                        <th class="px-6 py-4">Tarif</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Kandidat</th>
                        <th class="px-6 py-4 text-center">Suara Sah</th>
                        <th class="px-6 py-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($events as $event)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4">
                                <a href="{{ route('cms.events.show', $event->id) }}" class="font-extrabold text-slate-900 hover:text-gold-700 transition-colors block text-sm">
                                    {{ $event->title }}
                                </a>
                                <div class="flex items-center gap-1.5 mt-1 text-[11px] text-slate-400">
                                    <span class="font-mono text-slate-500">/{{ $event->slug }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $event->created_at->diffForHumans() }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($event->voting_type === 'public_email')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-regular fa-envelope"></i> EMAIL OTP
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-extrabold bg-sapphire-50 text-sapphire-700 border border-sapphire-200">
                                        <i class="fa-solid fa-ticket"></i> TOKEN
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs whitespace-nowrap font-mono">
                                @if($event->price > 0)
                                    <span class="font-extrabold text-gold-700">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-slate-400 font-sans font-semibold">Gratis</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($event->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> AKTIF
                                    </span>
                                @elseif($event->status === 'draft')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-600">DRAFT</span>
                                @elseif($event->status === 'paused')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">JEDA</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">DITUTUP</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center font-extrabold font-mono text-slate-900">
                                {{ $event->candidates_count }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-extrabold font-mono text-slate-900">{{ number_format($event->votes_sum_quantity ?? 0, 0, ',', '.') }}</span>
                                @if($event->voting_type === 'token_only' && $event->price == 0)
                                    <span class="text-[10px] text-slate-400 block">dari {{ $event->tokens_count }} token</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('cms.events.show', $event->id) }}" class="px-3 py-1.5 rounded-lg bg-gold-50 hover:bg-gold-100 border border-gold-200/80 text-gold-800 text-xs font-bold transition-colors">
                                        <i class="fa-solid fa-sliders mr-1"></i> Kelola
                                    </a>
                                    <a href="{{ route('cms.events.edit', $event->id) }}" title="Edit Event" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>
                                    <form action="{{ route('cms.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Hapus event ini beserta seluruh kandidat, token, dan suara masuk?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Event" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition-colors cursor-pointer">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center space-y-2">
                                <i class="fa-regular fa-calendar-xmark text-3xl text-slate-300 block"></i>
                                <p class="text-sm font-bold text-slate-800">Belum Ada Event Pemilihan</p>
                                <a href="{{ route('cms.events.create') }}" class="inline-block text-xs font-bold text-gold-700 hover:underline">Buat event pertama sekarang &rarr;</a>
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
