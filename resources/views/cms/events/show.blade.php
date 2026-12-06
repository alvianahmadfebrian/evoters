@extends('layouts.cms')

@section('title', 'Monitor Event — ' . $event->title)
@section('page_title', 'Monitor & Manajemen Event')

@section('content')
<div class="space-y-8">

    <!-- Breadcrumb & Top Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('cms.events.index') }}" class="hover:text-gold-700 transition-colors">Event Voting</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
            @endif
            <span class="text-slate-900 font-bold truncate max-w-xs">{{ $event->title }}</span>
        </nav>
        <div class="flex items-center gap-2">
            <a href="{{ route('cms.events.results', $event->id) }}" class="btn-soft px-3.5 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
                <i class="fa-solid fa-chart-simple text-[11px] text-gold-600"></i>
                <span>Hasil Voting</span>
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('event.show', $event->slug) }}" target="_blank" class="btn-soft px-3.5 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-gold-600"></i>
                    <span>Lihat Kertas Suara</span>
                </a>
            @endif
            <a href="{{ route('cms.events.edit', $event->id) }}" class="btn-gold px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Event</span>
            </a>
        </div>
    </div>

    <!-- Event Overview & Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Event Details -->
        <div class="lg:col-span-8 surface-card p-6 sm:p-7 rounded-2xl space-y-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-gold-700">Konfigurasi Event</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-950 mt-0.5">{{ $event->title }}</h2>
                </div>
                @if($event->status === 'active')
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-extrabold uppercase">Aktif</span>
                @elseif($event->status === 'paused')
                    <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-extrabold uppercase">Jeda</span>
                @elseif($event->status === 'closed')
                    <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-extrabold uppercase">Tutup</span>
                @else
                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-extrabold uppercase">Draft</span>
                @endif
            </div>

            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                {{ $event->description ?: 'Belum ada deskripsi rinci untuk event ini.' }}
            </p>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100 text-xs">
                <div>
                    <span class="text-slate-400 font-semibold block">Metode Verifikasi</span>
                    <span class="font-extrabold text-slate-900 mt-0.5 inline-flex items-center gap-1.5">
                        @if($event->voting_type === 'public_email')
                            <i class="fa-regular fa-envelope text-emerald-600"></i> Email OTP
                        @else
                            <i class="fa-solid fa-ticket text-sapphire-600"></i> Token Privat
                        @endif
                    </span>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold block">Visibilitas Hasil</span>
                    <span class="font-bold text-slate-900 mt-0.5 block">
                        @if($event->show_results === 'always') Selalu Terbuka
                        @elseif($event->show_results === 'after_voting') Setelah Memilih
                        @elseif($event->show_results === 'after_closed') Setelah Ditutup
                        @else Rahasia (Admin)
                        @endif
                    </span>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold block">Tarif Voting</span>
                    <span class="font-extrabold text-gold-700 font-mono mt-0.5 block">
                        {{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}
                    </span>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold block">Waktu Mulai</span>
                    <span class="font-bold text-slate-800 mt-0.5 block">{{ $event->start_time ? $event->start_time->format('d M Y, H:i') : 'Fleksibel' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold block">Waktu Berakhir</span>
                    <span class="font-bold text-slate-800 mt-0.5 block">{{ $event->end_time ? $event->end_time->format('d M Y, H:i') : 'Fleksibel' }}</span>
                </div>
            </div>
        </div>

        <!-- Turnout Metric Card -->
        <div class="lg:col-span-4 surface-dark p-6 sm:p-7 rounded-2xl flex flex-col justify-between space-y-5">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-gold-300">Akumulasi Suara</span>
            <div>
                <p class="text-xs text-slate-300 font-medium">Total Suara Sah Terkumpul</p>
                <div class="text-4xl font-extrabold text-white font-mono mt-1">{{ number_format($totalVotes, 0, ',', '.') }}</div>
                @if($event->voting_type === 'token_only')
                    <p class="text-[11px] text-slate-400 mt-1">Dari {{ $totalTokens }} token diterbitkan</p>
                @endif
            </div>

            @if($event->voting_type === 'token_only' && $totalTokens > 0)
                @php $pct = round(($usedTokens / $totalTokens) * 100, 1); @endphp
                <div class="space-y-1.5">
                    <div class="flex justify-between text-xs font-bold">
                        <span class="text-slate-300">Serapan Token</span>
                        <span class="text-gold-300 font-mono">{{ $pct }}%</span>
                    </div>
                    <div class="w-full bg-white/10 rounded-full h-2 overflow-hidden">
                        <div class="bg-gold-500 h-full rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @else
                <div class="p-3 rounded-xl bg-white/[0.07] border border-white/10 text-xs text-slate-200 flex items-center gap-2">
                    <i class="fa-solid {{ $event->isOpen() ? 'fa-circle-check text-emerald-400' : 'fa-clock text-amber-400' }}"></i>
                    <span>{{ $event->isOpen() ? 'Menerima suara pemilih secara aktif.' : 'Sesi pemungutan suara tidak sedang dibuka.' }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Per-Event Organizer Accounts (Super Admin Only) -->
    @if(auth()->user()->isAdmin())
        <div class="surface-card rounded-2xl p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-base font-extrabold text-slate-950 flex items-center gap-2">
                        <i class="fa-solid fa-user-gear text-gold-600"></i>
                        <span>Akun Pengelola Event ({{ $event->accounts->count() }})</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Akun yang dibuat di sini hanya dapat mengakses dan mengelola event ini saja saat login di <span class="font-mono text-slate-700">/cms-admin/login</span>.</p>
                </div>
                <button type="button" onclick="toggleEventAccountForm()" class="btn-gold px-3.5 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 self-start sm:self-auto cursor-pointer">
                    <i class="fa-solid fa-user-plus text-[10px]"></i>
                    <span>Buat Akun Event</span>
                </button>
            </div>

            <!-- Add Event Account Form -->
            <div id="add-event-account-card" class="rounded-2xl p-5 border border-slate-200 bg-slate-50/80 hidden">
                <form action="{{ route('cms.event-accounts.store', $event->id) }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div class="space-y-1">
                            <label for="acc_name" class="block text-xs font-semibold text-slate-700">Username <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" id="acc_name" required placeholder="panitia_event1" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-sm">
                        </div>
                        <div class="space-y-1">
                            <label for="acc_email" class="block text-xs font-semibold text-slate-700">Email <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" id="acc_email" required placeholder="panitia@evoters.id" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-sm">
                        </div>
                        <div class="space-y-1">
                            <label for="acc_password" class="block text-xs font-semibold text-slate-700">Password <span class="text-rose-500">*</span></label>
                            <input type="text" name="password" id="acc_password" required minlength="6" placeholder="Min. 6 karakter" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-sm font-mono">
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button type="button" onclick="toggleEventAccountForm()" class="btn-soft px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">Batal</button>
                        <button type="submit" class="btn-gold px-5 py-2 rounded-xl text-xs font-bold cursor-pointer">Simpan Akun</button>
                    </div>
                </form>
            </div>

            <!-- Accounts List -->
            @if($event->accounts->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-5 py-5 text-center text-xs text-slate-500">
                    Belum ada akun panitia khusus untuk event ini.
                </div>
            @else
                <div class="divide-y divide-slate-100 border border-slate-200/80 rounded-xl overflow-hidden bg-white">
                    @foreach($event->accounts as $account)
                        <div class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $account->name }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ $account->email }}</p>
                            </div>
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <span class="hidden sm:inline text-[11px] text-slate-400">Dibuat {{ $account->created_at->diffForHumans() }}</span>
                                <form action="{{ route('cms.event-accounts.destroy', [$event->id, $account->id]) }}" method="POST" onsubmit="return confirm('Hapus akun panitia {{ $account->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition-colors cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Event Categories Management -->
    <div class="surface-card rounded-2xl p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-base font-extrabold text-slate-950 flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-gold-600"></i>
                    <span>Kategori Event ({{ $event->categories->count() }})</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelompokkan kandidat ke dalam kategori terpisah agar hasil voting dapat dilihat per kategori.</p>
            </div>
            <button type="button" onclick="toggleCategoryForm()" class="btn-gold px-3.5 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 self-start sm:self-auto cursor-pointer">
                <i class="fa-solid fa-plus text-[10px]"></i>
                <span>Tambah Kategori</span>
            </button>
        </div>

        <!-- Add Category Inline Form -->
        <div id="add-category-card" class="rounded-2xl p-5 border border-gold-300 bg-gold-50/40 hidden">
            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-folder-plus text-gold-600"></i>
                <span>Buat Kategori Baru</span>
            </h4>
            <form action="{{ route('cms.categories.store', $event->id) }}" method="POST" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3.5">
                    <div class="sm:col-span-3 space-y-1">
                        <label for="cat_name" class="block text-xs font-bold text-slate-700">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="cat_name" required placeholder="Contoh: Divisi Umum, Colour Guard, Ketua OSIS..." class="input-modern w-full px-3.5 py-2.5 rounded-xl text-sm font-medium">
                    </div>
                    <div class="space-y-1">
                        <label for="cat_sort" class="block text-xs font-bold text-slate-700">Urutan</label>
                        <input type="number" name="sort_order" id="cat_sort" min="0" value="{{ $event->categories->count() + 1 }}" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-sm font-mono font-bold">
                    </div>
                </div>
                <div class="space-y-1">
                    <label for="cat_desc" class="block text-xs font-bold text-slate-700">Deskripsi Singkat (Opsional)</label>
                    <input type="text" name="description" id="cat_desc" placeholder="Keterangan singkat kategori ini..." class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs">
                </div>
                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button" onclick="toggleCategoryForm()" class="btn-soft px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="btn-gold px-5 py-2 rounded-xl text-xs font-bold cursor-pointer">Simpan Kategori</button>
                </div>
            </form>
        </div>

        <!-- Categories List -->
        @if($event->categories->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-5 py-6 text-center text-xs text-slate-500">
                Belum ada kategori pada event ini. Klik <strong>Tambah Kategori</strong> jika ingin membagi kandidat & hasil voting per kategori.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($event->categories as $category)
                    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md bg-gold-100 text-gold-800 text-[10px] font-extrabold font-mono">#{{ $category->sort_order }}</span>
                                    <h4 class="text-sm font-extrabold text-slate-900 truncate">{{ $category->name }}</h4>
                                </div>
                                @if($category->description)
                                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $category->description }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-1 flex-shrink-0">
                                <a
                                    href="{{ route('cms.events.results.category', ['event' => $event->id, 'categorySlug' => $category->slug]) }}"
                                    title="Lihat Hasil Kategori"
                                    class="w-7 h-7 rounded-lg bg-white border border-slate-200 hover:bg-gold-50 text-gold-700 flex items-center justify-center transition-colors"
                                >
                                    <i class="fa-solid fa-chart-simple text-[11px]"></i>
                                </a>
                                <button
                                    type="button"
                                    onclick="toggleEditCategory({{ $category->id }})"
                                    title="Edit Kategori"
                                    class="w-7 h-7 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 flex items-center justify-center transition-colors cursor-pointer"
                                >
                                    <i class="fa-solid fa-pen text-[11px]"></i>
                                </button>
                                <form action="{{ route('cms.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Kandidat di dalamnya tidak akan terhapus.')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Kategori" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition-colors cursor-pointer">
                                        <i class="fa-solid fa-trash text-[11px]"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-200/60">
                            <span><strong class="text-slate-800 font-mono">{{ $category->candidates_count }}</strong> Kandidat</span>
                            <span class="font-mono text-[10px] text-slate-400 truncate max-w-[140px]">{{ $category->slug }}</span>
                        </div>

                        <!-- Inline Edit Category Form -->
                        <form id="edit-category-{{ $category->id }}" action="{{ route('cms.categories.update', $category->id) }}" method="POST" class="hidden pt-3 border-t border-slate-200 space-y-2.5">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-3 gap-2">
                                <input type="text" name="name" value="{{ $category->name }}" required class="col-span-2 input-modern px-3 py-1.5 rounded-lg text-xs font-semibold">
                                <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" class="input-modern px-3 py-1.5 rounded-lg text-xs font-mono font-bold">
                            </div>
                            <input type="text" name="description" value="{{ $category->description }}" placeholder="Deskripsi singkat..." class="input-modern w-full px-3 py-1.5 rounded-lg text-xs">
                            <div class="flex justify-end gap-1.5">
                                <button type="button" onclick="toggleEditCategory({{ $category->id }})" class="btn-soft px-3 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">Batal</button>
                                <button type="submit" class="btn-gold px-3.5 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer">Simpan</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Candidates & Live Votes Split -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7">
        <!-- Candidates Management -->
        <div class="lg:col-span-8 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-950">Daftar Kandidat Ballot</h3>
                    <p class="text-xs text-slate-500">Tambah atau perbarui profil kandidat peserta pemilihan.</p>
                </div>
                <button type="button" onclick="toggleCandidateForm()" class="btn-gold px-3.5 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    <span>Tambah Kandidat</span>
                </button>
            </div>

            <!-- Add Candidate Inline Form -->
            <div id="add-candidate-card" class="surface-card rounded-2xl p-6 border-gold-300 bg-gold-50/30 hidden">
                <h4 class="text-sm font-extrabold text-slate-950 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-user-plus text-gold-600"></i>
                    <span>Registrasi Kandidat Baru</span>
                </h4>
                <form action="{{ route('cms.candidates.store', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2 space-y-1">
                            <label for="c_name" class="block text-xs font-bold text-slate-700">Nama Tim / Sekolah</label>
                            <input type="text" name="name" id="c_name" required placeholder="Contoh: SDN Cigombong 02 Lido" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-sm font-medium">
                        </div>
                        <div class="space-y-1">
                            <label for="c_num" class="block text-xs font-bold text-slate-700">Nomor Urut</label>
                            <input type="number" name="candidate_number" id="c_num" required placeholder="1" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-sm font-mono font-bold">
                        </div>
                    </div>

                    @if($event->categories->isNotEmpty())
                        <div class="space-y-1">
                            <label for="c_category" class="block text-xs font-bold text-slate-700">Kategori</label>
                            <select name="category_id" id="c_category" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-sm font-medium">
                                <option value="">— Tanpa Kategori (Umum) —</option>
                                @foreach($event->categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="space-y-1">
                        <label for="c_photo" class="block text-xs font-bold text-slate-700">Foto / Logo Tim (Opsional, Maks. 10MB)</label>
                        <input type="file" name="photo" id="c_photo" accept="image/*" class="input-modern w-full px-3 py-2 rounded-xl text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white cursor-pointer">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" onclick="toggleCandidateForm()" class="btn-soft px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">Batal</button>
                        <button type="submit" class="btn-gold px-5 py-2 rounded-xl text-xs font-bold cursor-pointer">Simpan Kandidat</button>
                    </div>
                </form>
            </div>

            <!-- Candidates Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @forelse($event->candidates as $candidate)
                    <div class="surface-card rounded-2xl overflow-hidden flex flex-col justify-between">
                        <div class="p-5 flex items-start gap-4">
                            <div class="w-24 h-16 rounded-xl border border-slate-200/80 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                @if($candidate->photo)
                                    <img src="{{ asset($candidate->photo) }}" alt="{{ $candidate->name }}" class="w-full h-full object-cover">
                                @else
                                    @php $theme = $candidate->card_theme; @endphp
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center text-center px-1.5 py-1 relative overflow-hidden gap-0.5"
                                        style="background: linear-gradient(135deg, {{ $theme['from'] }} 0%, {{ $theme['to'] }} 100%);"
                                    >
                                        @if($event->banner_image)
                                            <div class="bg-white/95 rounded px-1.5 py-0.5 max-w-[90%]">
                                                <img src="{{ asset($event->banner_image) }}" alt="{{ $event->title }}" class="max-h-6 w-auto mx-auto object-contain">
                                            </div>
                                        @else
                                            <span class="w-4 h-0.5 rounded-full flex-shrink-0" style="background-color: {{ $theme['accent'] }};"></span>
                                        @endif
                                        <span class="text-[8px] font-extrabold text-white leading-tight line-clamp-2 break-words">{{ $candidate->name }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0 flex-grow">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-900 text-white font-mono font-extrabold text-xs">
                                        {{ sprintf('%02d', $candidate->candidate_number) }}
                                    </span>
                                    <h4 class="text-sm font-extrabold text-slate-900 truncate">{{ $candidate->name }}</h4>
                                </div>
                                @if($candidate->category)
                                    <span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-md bg-gold-50 text-gold-800 border border-gold-200/80 text-[10px] font-extrabold">
                                        <i class="fa-solid fa-tag text-[9px] text-gold-600"></i>
                                        <span>{{ $candidate->category->name }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="px-5 py-3 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-600 font-semibold">
                                <i class="fa-solid fa-check-double text-gold-600 mr-1"></i>
                                <strong class="text-slate-900 font-mono">{{ number_format($candidate->votes_sum_quantity ?? 0, 0, ',', '.') }}</strong> Suara
                            </span>

                            @php
                                $teamVoteUrl = route('event.candidate.vote', ['slug' => $event->slug, 'candidate' => $candidate->id]);
                            @endphp
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    data-url="{{ $teamVoteUrl }}"
                                    data-name="{{ $candidate->name }}"
                                    onclick="copyTeamLinkBtn(this)"
                                    title="Salin Link Voting Tim"
                                    class="h-7 px-2 rounded-lg bg-white border border-slate-200 hover:bg-gold-50 hover:border-gold-300 text-slate-700 hover:text-gold-800 inline-flex items-center gap-1 text-[11px] font-bold transition-colors cursor-pointer"
                                >
                                    <i class="fa-solid fa-link text-[10px] text-gold-600"></i>
                                    <span class="hidden sm:inline">Link</span>
                                </button>
                                <button
                                    type="button"
                                    data-url="{{ $teamVoteUrl }}"
                                    data-name="{{ $candidate->name }}"
                                    data-num="{{ sprintf('%02d', $candidate->candidate_number) }}"
                                    data-cat="{{ $candidate->category->name ?? '' }}"
                                    onclick="openTeamQrBtn(this)"
                                    title="Lihat & Unduh QR Code Tim"
                                    class="w-7 h-7 rounded-lg bg-slate-900 hover:bg-slate-800 text-gold-300 flex items-center justify-center transition-colors cursor-pointer"
                                >
                                    <i class="fa-solid fa-qrcode text-[11px]"></i>
                                </button>
                                <a href="{{ route('cms.candidates.edit', $candidate->id) }}" title="Edit Tim" class="w-7 h-7 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 flex items-center justify-center transition-colors">
                                    <i class="fa-solid fa-pen text-[11px]"></i>
                                </a>
                                <form action="{{ route('cms.candidates.destroy', $candidate->id) }}" method="POST" onsubmit="return confirm('Hapus kandidat ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Tim" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition-colors cursor-pointer">
                                        <i class="fa-solid fa-trash text-[11px]"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2 surface-card rounded-2xl p-10 text-center space-y-2">
                        <i class="fa-solid fa-users-slash text-2xl text-slate-300 block"></i>
                        <p class="text-xs text-slate-500 font-semibold">Belum ada kandidat yang ditambahkan.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Activity Log -->
        <div class="lg:col-span-4 space-y-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-950">Log Suara Terkini</h3>
                <p class="text-xs text-slate-500">Riwayat masuk pada pemilihan ini.</p>
            </div>

            <div class="surface-card rounded-2xl divide-y divide-slate-100 max-h-[380px] overflow-y-auto">
                @forelse($recentVotes as $vote)
                    <div class="p-4 space-y-1 hover:bg-slate-50/70 transition-colors">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-extrabold text-slate-900">No. {{ sprintf('%02d', $vote->candidate->candidate_number) }}</span>
                            <span class="text-[11px] text-slate-400">{{ $vote->voted_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <span class="truncate font-mono">ID: {{ substr($vote->voter_identifier, 0, 10) }}...</span>
                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-mono font-bold">+{{ $vote->quantity }}</span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">Belum ada suara masuk.</div>
                @endforelse
            </div>

            @if($recentVotes->hasPages())
                <div class="pt-1">
                    {{ $recentVotes->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Token Generator Section -->
    @if($event->voting_type === 'token_only')
        <div class="pt-6 border-t border-slate-200/80 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-950">Manajemen Kode Token Privat</h3>
                    <p class="text-xs text-slate-500">Terbitkan dan bagikan kode token sekali pakai kepada pemilih resmi.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('cms.tokens.export', $event->id) }}" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-file-arrow-down"></i>
                        <span>Unduh CSV Token</span>
                    </a>
                    <button type="button" onclick="copyUnusedTokens()" class="btn-soft px-3.5 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                        <i class="fa-regular fa-copy text-gold-600"></i>
                        <span>Salin Token Tersedia</span>
                    </button>
                    <form action="{{ route('cms.tokens.clear', $event->id) }}" method="POST" onsubmit="return confirm('Hapus seluruh token yang belum terpakai?')" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-600 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Bersihkan Unused</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-4 surface-card rounded-2xl p-6 space-y-4">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-wand-magic-sparkles text-gold-600"></i>
                        <span>Generate Token Massal</span>
                    </h4>
                    <form action="{{ route('cms.tokens.generate', $event->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-1.5">
                            <label for="quantity" class="block text-xs font-semibold text-slate-600">Jumlah Token (1 – 1.000)</label>
                            <input type="number" name="quantity" id="quantity" required min="1" max="1000" value="50" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-sm font-mono font-bold">
                        </div>
                        <button type="submit" class="btn-gold w-full py-2.5 rounded-xl text-xs font-bold cursor-pointer">
                            <i class="fa-solid fa-bolt mr-1"></i> Generate Sekarang
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-8 surface-card rounded-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="text-[11px] text-slate-400 uppercase tracking-wider bg-slate-50 border-b border-slate-100 font-extrabold">
                                <tr>
                                    <th class="px-5 py-3.5">Kode Token</th>
                                    <th class="px-5 py-3.5">Status</th>
                                    <th class="px-5 py-3.5">Digunakan Pada</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($tokens as $token)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-5 py-3 font-mono font-bold text-slate-900 select-all {{ !$token->is_used ? 'token-code-unused' : '' }}">
                                            {{ $token->code }}
                                        </td>
                                        <td class="px-5 py-3">
                                            @if($token->is_used)
                                                <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-extrabold">TERPAKAI</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold">TERSEDIA</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3 text-slate-500">
                                            {{ $token->voted_at ? $token->voted_at->format('d M Y, H:i') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-5 py-10 text-center text-slate-400">Belum ada kode token yang diterbitkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($tokens->hasPages())
                        <div class="px-5 py-3.5 border-t border-slate-100">
                            {{ $tokens->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

</div>

<!-- Team QR Code & Direct Link Modal -->
<div id="team-qr-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4" onclick="if(event.target === this) closeTeamQrModal()">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 space-y-5 text-center">
        <div class="flex items-start justify-between gap-2 text-left">
            <div class="min-w-0">
                <div class="flex items-center gap-1.5 mb-1">
                    <span class="px-2 py-0.5 rounded bg-slate-900 text-white font-mono text-[10px] font-extrabold">NO. <span id="qr-modal-num">01</span></span>
                    <span id="qr-modal-cat" class="hidden px-2 py-0.5 rounded bg-gold-50 text-gold-800 border border-gold-200 text-[10px] font-bold"></span>
                </div>
                <h3 id="qr-modal-name" class="text-base font-extrabold text-slate-950 truncate">Nama Tim</h3>
            </div>
            <button type="button" onclick="closeTeamQrModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer flex-shrink-0">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <div class="inline-block p-4 bg-white rounded-2xl border-2 border-slate-200 shadow-xs mx-auto">
            <canvas id="team-qr-canvas" class="w-52 h-52 block rounded-lg"></canvas>
            <div id="team-qr-work" class="hidden"></div>
        </div>

        <div class="space-y-2">
            <div class="flex items-center gap-1.5 p-2 rounded-xl bg-slate-50 border border-slate-200 text-left">
                <input type="text" id="qr-modal-url" readonly class="w-full bg-transparent text-[11px] font-mono text-slate-700 focus:outline-none truncate">
                <button type="button" onclick="copyCurrentModalUrl()" class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-slate-800 cursor-pointer flex-shrink-0">
                    Salin
                </button>
            </div>
            <button type="button" onclick="downloadTeamQr()" class="btn-gold w-full py-2.5 px-4 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 cursor-pointer">
                <i class="fa-solid fa-download"></i>
                <span>Unduh QR Code (PNG HD)</span>
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentQrFileName = 'QR-Tim.png';
    const teamQrLogoImg = new Image();
    let teamQrLogoReady = false;
    teamQrLogoImg.crossOrigin = 'anonymous';
    teamQrLogoImg.onload = () => { teamQrLogoReady = true; };
    teamQrLogoImg.src = @json(asset('images/logo2.png') . '?v=20261207');

    function copyTeamLinkBtn(btn) {
        copyTeamLink(btn.dataset.url || '', btn.dataset.name || 'Tim');
    }

    function openTeamQrBtn(btn) {
        openTeamQrModal(
            btn.dataset.url || '',
            btn.dataset.name || 'Tim',
            btn.dataset.num || '01',
            btn.dataset.cat || ''
        );
    }

    function copyTeamLink(url, name) {
        const done = () => {
            if (window.showAppToast) {
                window.showAppToast(`Link voting "${name}" berhasil disalin!`, 'success');
            }
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(done).catch(() => fallbackCopyText(url, done));
        } else {
            fallbackCopyText(url, done);
        }
    }

    function fallbackCopyText(text, cb) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        if (cb) cb();
    }

    async function drawTeamQrCanvas(url) {
        const qrSize = 720;
        const src = document.createElement('canvas');

        if (typeof window.renderEvotersQrToCanvas !== 'function') {
            return;
        }

        try {
            await window.renderEvotersQrToCanvas(src, url, {
                width: qrSize,
                margin: 2,
                errorCorrectionLevel: 'H',
                color: {
                    dark: '#0f172a',
                    light: '#ffffff',
                },
            });
        } catch (err) {
            console.error('Team QR generation error:', err);
            return;
        }

        const out = document.getElementById('team-qr-canvas');
        if (!out) return;

        const pad = 36;
        const total = qrSize + pad * 2;
        out.width = total;
        out.height = total;
        const ctx = out.getContext('2d');

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, total, total);
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(src, pad, pad, qrSize, qrSize);
        ctx.imageSmoothingEnabled = true;

        if (teamQrLogoReady) {
            const badge = Math.round(qrSize * 0.18);
            const bx = pad + (qrSize - badge) / 2;
            const by = pad + (qrSize - badge) / 2;
            const r = Math.round(badge * 0.2);

            ctx.beginPath();
            ctx.moveTo(bx + r, by);
            ctx.arcTo(bx + badge, by, bx + badge, by + badge, r);
            ctx.arcTo(bx + badge, by + badge, bx, by + badge, r);
            ctx.arcTo(bx, by + badge, bx, by, r);
            ctx.arcTo(bx, by, bx + badge, by, r);
            ctx.closePath();
            ctx.fillStyle = '#ffffff';
            ctx.fill();
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 6;
            ctx.stroke();

            const inner = Math.round(badge * 0.12);
            const ratio = Math.min((badge - inner * 2) / teamQrLogoImg.naturalWidth, (badge - inner * 2) / teamQrLogoImg.naturalHeight);
            const dw = teamQrLogoImg.naturalWidth * ratio;
            const dh = teamQrLogoImg.naturalHeight * ratio;
            ctx.drawImage(teamQrLogoImg, bx + (badge - dw) / 2, by + (badge - dh) / 2, dw, dh);
        }
    }

    function openTeamQrModal(url, name, num, category) {
        document.getElementById('qr-modal-name').textContent = name;
        document.getElementById('qr-modal-num').textContent = num;
        document.getElementById('qr-modal-url').value = url;

        const catEl = document.getElementById('qr-modal-cat');
        if (category) {
            catEl.textContent = category;
            catEl.classList.remove('hidden');
        } else {
            catEl.classList.add('hidden');
        }

        const safeName = name.replace(/[^a-zA-Z0-9_-]+/g, '-').replace(/^-|-$/g, '');
        currentQrFileName = `QR-No${num}-${safeName}.png`;

        drawTeamQrCanvas(url);

        const modal = document.getElementById('team-qr-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeTeamQrModal() {
        const modal = document.getElementById('team-qr-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function copyCurrentModalUrl() {
        const url = document.getElementById('qr-modal-url').value;
        const name = document.getElementById('qr-modal-name').textContent;
        copyTeamLink(url, name);
    }

    function downloadTeamQr() {
        const canvas = document.getElementById('team-qr-canvas');
        if (!canvas) return;
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = currentQrFileName;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
    function toggleCandidateForm() {
        const card = document.getElementById('add-candidate-card');
        card.classList.toggle('hidden');
    }

    function toggleCategoryForm() {
        const card = document.getElementById('add-category-card');
        card.classList.toggle('hidden');
    }

    function toggleEditCategory(id) {
        const form = document.getElementById('edit-category-' + id);
        if (form) form.classList.toggle('hidden');
    }

    function toggleEventAccountForm() {
        const card = document.getElementById('add-event-account-card');
        if (card) card.classList.toggle('hidden');
    }

    function copyUnusedTokens() {
        const elements = document.querySelectorAll('.token-code-unused');
        if (elements.length === 0) {
            if (window.showAppToast) window.showAppToast('Tidak ada token tersedia di halaman ini.', 'info');
            return;
        }
        const codes = Array.from(elements).map(el => el.innerText.trim());
        navigator.clipboard.writeText(codes.join('\n')).then(() => {
            if (window.showAppToast) {
                window.showAppToast(`Berhasil menyalin ${codes.length} kode token!`, 'success');
            }
        });
    }
</script>
@endsection
