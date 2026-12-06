@extends('layouts.cms')

@section('title', 'Buat Event Baru — eVoters CMS')
@section('page_title', 'Buat Event Voting Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('cms.events.index') }}" class="hover:text-gold-700 transition-colors">Event Voting</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="text-slate-900 font-bold">Buat Baru</span>
    </nav>

    <div class="surface-card rounded-3xl p-6 sm:p-8">
        <form action="{{ route('cms.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="space-y-1.5">
                <label for="title" class="block text-xs font-bold text-slate-700">Judul Event / Pemilihan <span class="text-rose-500">*</span></label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    required
                    value="{{ old('title') }}"
                    placeholder="Contoh: Pemilihan Ketua OSIS SMA Negeri 1"
                    class="input-modern w-full px-4 py-3 rounded-xl text-sm font-medium"
                >
            </div>

            <div class="space-y-1.5">
                <label for="description" class="block text-xs font-bold text-slate-700">Deskripsi & Petunjuk Pelaksanaan</label>
                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    placeholder="Tuliskan petunjuk pemilihan, ketentuan, atau informasi umum event..."
                    class="input-modern w-full px-4 py-3 rounded-xl text-sm leading-relaxed"
                >{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="space-y-1.5">
                    <label for="voting_type" class="block text-xs font-bold text-slate-700">Metode Verifikasi</label>
                    <select name="voting_type" id="voting_type" required class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-semibold">
                        <option value="public_email" {{ old('voting_type') === 'public_email' ? 'selected' : '' }}>Email Terbuka (OTP Email)</option>
                        <option value="token_only" {{ old('voting_type') === 'token_only' ? 'selected' : '' }}>Token Privat (Kode Unik)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="show_results" class="block text-xs font-bold text-slate-700">Visibilitas Hasil</label>
                    <select name="show_results" id="show_results" required class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-semibold">
                        <option value="always" {{ old('show_results') === 'always' ? 'selected' : '' }}>Selalu Publik</option>
                        <option value="after_voting" {{ old('show_results') === 'after_voting' ? 'selected' : '' }}>Setelah Voter Memilih</option>
                        <option value="after_closed" {{ old('show_results') === 'after_closed' ? 'selected' : '' }}>Setelah Event Ditutup</option>
                        <option value="secret" {{ old('show_results') === 'secret' ? 'selected' : '' }}>Rahasia (Khusus Admin)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="price" class="block text-xs font-bold text-slate-700">Tarif / Suara (Rp)</label>
                    <input
                        type="number"
                        name="price"
                        id="price"
                        min="0"
                        value="{{ old('price', 0) }}"
                        placeholder="0 untuk Gratis"
                        class="input-modern w-full px-3.5 py-3 rounded-xl text-sm font-mono font-bold"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label for="start_time" class="block text-xs font-bold text-slate-700">Waktu Mulai (Opsional)</label>
                    <input
                        type="datetime-local"
                        name="start_time"
                        id="start_time"
                        value="{{ old('start_time') }}"
                        class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-medium"
                    >
                </div>

                <div class="space-y-1.5">
                    <label for="end_time" class="block text-xs font-bold text-slate-700">Waktu Berakhir (Opsional)</label>
                    <input
                        type="datetime-local"
                        name="end_time"
                        id="end_time"
                        value="{{ old('end_time') }}"
                        class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-medium"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-bold text-slate-700">Status Awal Event</label>
                    <select name="status" id="status" required class="input-modern w-full px-3.5 py-3 rounded-xl text-xs font-semibold">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Persiapan)</option>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif (Voting Dibuka)</option>
                        <option value="paused" {{ old('status') === 'paused' ? 'selected' : '' }}>Jeda Sementara</option>
                        <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Ditutup</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="banner_image" class="block text-xs font-bold text-slate-700">Banner Event (Maks. 2MB)</label>
                    <input
                        type="file"
                        name="banner_image"
                        id="banner_image"
                        accept="image/*"
                        class="input-modern w-full px-3 py-2 rounded-xl text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-slate-800 cursor-pointer"
                    >
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('cms.events.index') }}" class="btn-soft px-5 py-2.5 rounded-xl text-xs font-bold">Batal</a>
                <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan & Buat Event</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
