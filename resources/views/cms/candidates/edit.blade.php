@extends('layouts.cms')

@section('title', 'Edit Kandidat — ' . $candidate->name)
@section('page_title', 'Perbarui Profil Kandidat')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('cms.events.index') }}" class="hover:text-gold-700 transition-colors">Event Voting</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        @endif
        <a href="{{ route('cms.events.show', $candidate->event_id) }}" class="hover:text-gold-700 transition-colors truncate max-w-xs">{{ $candidate->event->title }}</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="text-slate-900 font-bold truncate">{{ $candidate->name }}</span>
    </nav>

    <div class="surface-card rounded-3xl p-6 sm:p-8">
        <form action="{{ route('cms.candidates.update', $candidate->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="sm:col-span-2 space-y-1.5">
                    <label for="name" class="block text-xs font-bold text-slate-700">Nama Lengkap Kandidat <span class="text-rose-500">*</span></label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        required
                        value="{{ old('name', $candidate->name) }}"
                        class="input-modern w-full px-4 py-3 rounded-xl text-sm font-medium"
                    >
                </div>

                <div class="space-y-1.5">
                    <label for="candidate_number" class="block text-xs font-bold text-slate-700">Nomor Urut Ballot <span class="text-rose-500">*</span></label>
                    <input
                        type="number"
                        name="candidate_number"
                        id="candidate_number"
                        required
                        value="{{ old('candidate_number', $candidate->candidate_number) }}"
                        class="input-modern w-full px-4 py-3 rounded-xl text-sm font-mono font-bold"
                    >
                </div>
            </div>

            @if($candidate->event && $candidate->event->categories->isNotEmpty())
                <div class="space-y-1.5">
                    <label for="category_id" class="block text-xs font-bold text-slate-700">Kategori Event</label>
                    <select
                        name="category_id"
                        id="category_id"
                        class="input-modern w-full px-4 py-3 rounded-xl text-sm font-medium"
                    >
                        <option value="">— Tanpa Kategori (Umum) —</option>
                        @foreach($candidate->event->categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id', $candidate->category_id) === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="space-y-1.5">
                <label for="description" class="block text-xs font-bold text-slate-700">Visi, Misi & Program Kerja</label>
                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    placeholder="Tuliskan visi, misi, serta profil singkat kandidat..."
                    class="input-modern w-full px-4 py-3 rounded-xl text-sm leading-relaxed"
                >{{ old('description', $candidate->description) }}</textarea>
            </div>

            <div class="space-y-2">
                <label for="photo" class="block text-xs font-bold text-slate-700">Ganti Foto Kandidat (Maks. 2MB)</label>
                <input
                    type="file"
                    name="photo"
                    id="photo"
                    accept="image/*"
                    class="input-modern w-full px-3 py-2 rounded-xl text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white cursor-pointer"
                >
                @if($candidate->photo)
                    <div class="flex items-center gap-3 pt-1">
                        <img src="{{ asset($candidate->photo) }}" alt="{{ $candidate->name }}" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                        <span class="text-[11px] text-slate-400">Foto kandidat aktif saat ini</span>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('cms.events.show', $candidate->event_id) }}" class="btn-soft px-5 py-2.5 rounded-xl text-xs font-bold">Batal</a>
                <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
