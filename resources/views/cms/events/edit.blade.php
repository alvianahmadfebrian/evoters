@extends('layouts.cms')

@section('title', 'Edit Event — ' . $event->title)
@section('page_title', 'Perbarui Pengaturan Event')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('cms.events.index') }}" class="hover:text-gold-700 transition-colors">Event Voting</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        @endif
        <a href="{{ route('cms.events.show', $event->id) }}" class="hover:text-gold-700 transition-colors truncate max-w-xs">{{ $event->title }}</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="text-slate-900 font-bold">Edit</span>
    </nav>

    <div class="surface-card rounded-3xl p-6 sm:p-8">
        <form action="{{ route('cms.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="space-y-1.5">
                <label for="title" class="block text-xs font-bold text-slate-700">Judul Event / Pemilihan <span class="text-rose-500">*</span></label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    required
                    value="{{ old('title', $event->title) }}"
                    class="input-modern w-full px-4 py-3 rounded-xl text-sm font-medium"
                >
            </div>

            <div class="space-y-1.5">
                <label for="description" class="block text-xs font-bold text-slate-700">Deskripsi & Petunjuk Pelaksanaan</label>
                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    class="input-modern w-full px-4 py-3 rounded-xl text-sm leading-relaxed"
                >{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="space-y-1.5">
                    <label for="voting_type" class="block text-xs font-bold text-slate-700">Metode Verifikasi</label>
                    <select name="voting_type" id="voting_type" required class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-semibold">
                        <option value="public_email" {{ old('voting_type', $event->voting_type) === 'public_email' ? 'selected' : '' }}>Email Terbuka (OTP Email)</option>
                        <option value="token_only" {{ old('voting_type', $event->voting_type) === 'token_only' ? 'selected' : '' }}>Token Privat (Kode Unik)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="show_results" class="block text-xs font-bold text-slate-700">Visibilitas Hasil</label>
                    <select name="show_results" id="show_results" required class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-semibold">
                        <option value="always" {{ old('show_results', $event->show_results) === 'always' ? 'selected' : '' }}>Selalu Publik</option>
                        <option value="after_voting" {{ old('show_results', $event->show_results) === 'after_voting' ? 'selected' : '' }}>Setelah Voter Memilih</option>
                        <option value="after_closed" {{ old('show_results', $event->show_results) === 'after_closed' ? 'selected' : '' }}>Setelah Event Ditutup</option>
                        <option value="secret" {{ old('show_results', $event->show_results) === 'secret' ? 'selected' : '' }}>Rahasia (Khusus Admin)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="price" class="block text-xs font-bold text-slate-700">Tarif / Suara (Rp)</label>
                    <input
                        type="number"
                        name="price"
                        id="price"
                        min="0"
                        value="{{ old('price', $event->price) }}"
                        class="input-modern w-full px-3.5 py-3 rounded-xl text-sm font-mono font-bold"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label for="start_time" class="block text-xs font-bold text-slate-700">Waktu Mulai</label>
                    <input
                        type="datetime-local"
                        name="start_time"
                        id="start_time"
                        value="{{ old('start_time', $event->start_time ? $event->start_time->format('Y-m-d\TH:i') : '') }}"
                        class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-medium"
                    >
                </div>

                <div class="space-y-1.5">
                    <label for="end_time" class="block text-xs font-bold text-slate-700">Waktu Berakhir</label>
                    <input
                        type="datetime-local"
                        name="end_time"
                        id="end_time"
                        value="{{ old('end_time', $event->end_time ? $event->end_time->format('Y-m-d\TH:i') : '') }}"
                        class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-medium"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-bold text-slate-700">Status Event</label>
                    <select name="status" id="status" required class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-semibold">
                        <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draft (Persiapan)</option>
                        <option value="active" {{ old('status', $event->status) === 'active' ? 'selected' : '' }}>Aktif (Voting Dibuka)</option>
                        <option value="paused" {{ old('status', $event->status) === 'paused' ? 'selected' : '' }}>Jeda Sementara</option>
                        <option value="closed" {{ old('status', $event->status) === 'closed' ? 'selected' : '' }}>Ditutup</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="banner_image" class="block text-xs font-bold text-slate-700">Ganti Banner Event (Maks. 2MB)</label>
                    <input
                        type="file"
                        name="banner_image"
                        id="banner_image"
                        accept="image/*"
                        class="input-modern w-full px-3 py-2 rounded-xl text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-slate-800 cursor-pointer"
                    >
                    @if($event->banner_image)
                        <div class="flex items-center gap-2.5 pt-1">
                            <img src="{{ asset($event->banner_image) }}" alt="Banner" class="w-20 h-12 rounded-lg object-cover border border-slate-200">
                            <span class="text-[11px] text-slate-400">Banner aktif saat ini</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('cms.events.show', $event->id) }}" class="btn-soft px-5 py-2.5 rounded-xl text-xs font-bold">Batal</a>
                <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
