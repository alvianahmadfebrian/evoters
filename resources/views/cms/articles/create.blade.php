@extends('layouts.cms')

@section('title', 'Tulis Artikel Baru — eVoters CMS')
@section('page_title', 'Tulis Artikel Berita Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
            <a href="{{ route('cms.articles.index') }}" class="hover:text-gold-700 transition-colors">Semua Berita</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
            <span class="text-slate-900 font-bold">Tulis Baru</span>
        </nav>
        <a href="{{ route('cms.articles.index') }}" class="btn-soft px-3.5 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left text-[10px]"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="surface-card rounded-3xl p-6 sm:p-8">
        <form action="{{ route('cms.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2 space-y-1.5">
                    <label for="title" class="block text-xs font-bold text-slate-700">Judul Artikel Berita <span class="text-rose-500">*</span></label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title') }}"
                        placeholder="Contoh: Sukses Digelar, Pemilihan Ketua Umum Berjalan Transparan"
                        required
                        class="input-modern w-full px-4 py-3 rounded-xl text-sm font-medium"
                    >
                </div>

                <div class="space-y-1.5">
                    <label for="category" class="block text-xs font-bold text-slate-700">Topik / Kategori</label>
                    <input
                        type="text"
                        name="category"
                        id="category"
                        value="{{ old('category', 'Berita') }}"
                        placeholder="Contoh: Liputan, Pengumuman, Edukasi"
                        class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs font-medium"
                    >
                </div>

                <div class="space-y-1.5">
                    <label for="author_name" class="block text-xs font-bold text-slate-700">Nama Penulis / Redaksi</label>
                    <input
                        type="text"
                        name="author_name"
                        id="author_name"
                        value="{{ old('author_name', auth()->user()->name ?? 'Redaksi eVoters.id') }}"
                        class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs font-medium"
                    >
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-bold text-slate-700">Status Publikasi <span class="text-rose-500">*</span></label>
                    <select name="status" id="status" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs font-semibold">
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Terbitkan Sekarang</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Simpan sebagai Draft</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="published_at" class="block text-xs font-bold text-slate-700">Tanggal Publikasi</label>
                    <input
                        type="datetime-local"
                        name="published_at"
                        id="published_at"
                        value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                        class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs font-medium"
                    >
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="block text-xs font-bold text-slate-700">Gambar Utama / Thumbnail (Maks. 10MB)</label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <div id="image-preview" class="w-36 h-24 rounded-xl bg-slate-100 border border-slate-200/80 flex items-center justify-center overflow-hidden flex-shrink-0 text-slate-400">
                            <i class="fa-regular fa-image text-2xl"></i>
                        </div>
                        <div class="flex-grow">
                            <input
                                type="file"
                                name="image"
                                id="image"
                                accept="image/*"
                                onchange="previewImage(this)"
                                class="input-modern w-full px-3 py-2 rounded-xl text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white cursor-pointer"
                            >
                            <p class="text-[11px] text-slate-400 mt-1">Rekomendasi rasio landscape 16:9 (JPG, PNG, WEBP).</p>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 space-y-1.5">
                    <label for="excerpt" class="block text-xs font-bold text-slate-700">Ringkasan Singkat (Opsional)</label>
                    <textarea
                        name="excerpt"
                        id="excerpt"
                        rows="2"
                        placeholder="Ringkasan pembuka yang akan ditampilkan pada kartu daftar berita..."
                        class="input-modern w-full px-4 py-2.5 rounded-xl text-xs leading-relaxed"
                    >{{ old('excerpt') }}</textarea>
                </div>

                <div class="md:col-span-2 space-y-1.5">
                    <label for="content" class="block text-xs font-bold text-slate-700">Isi Artikel Lengkap <span class="text-rose-500">*</span></label>
                    <textarea
                        name="content"
                        id="content"
                        rows="12"
                        required
                        placeholder="Tuliskan isi berita atau panduan secara lengkap di sini..."
                        class="input-modern w-full px-4 py-3 rounded-xl text-sm leading-relaxed"
                    >{{ old('content') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('cms.articles.index') }}" class="btn-soft px-5 py-2.5 rounded-xl text-xs font-bold">Batal</a>
                <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Simpan & Publikasikan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        const preview = document.getElementById('image-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
