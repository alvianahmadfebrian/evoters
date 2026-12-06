@extends('layouts.app')

@section('title', $event->title . ' — Kertas Suara eVoters.id')

@section('content')
<div class="space-y-10 pb-14">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-gold-700 transition-colors">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <a href="{{ route('events.list') }}" class="hover:text-gold-700 transition-colors">Event Voting</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="text-slate-900 font-bold truncate max-w-xs sm:max-w-md">{{ $event->title }}</span>
    </nav>

    <!-- Event Hero Showcase Card -->
    <section class="bg-white border border-slate-200/90 rounded-3xl overflow-hidden shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <!-- Left Banner -->
            <div class="lg:col-span-5 aspect-[16/10] lg:aspect-auto lg:min-h-[280px] relative bg-slate-100 overflow-hidden">
                @if($event->banner_image)
                    <img src="{{ asset($event->banner_image) }}" alt="{{ $event->title }}" decoding="async" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-[#162750] to-[#0f1b38] flex items-center justify-center relative">
                        <i class="fa-solid fa-check-to-slot text-5xl text-gold-400/50"></i>
                    </div>
                @endif

                <div class="absolute top-4 left-4">
                    @if($event->isOpen())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/95 text-emerald-700 shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Voting Dibuka
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-slate-900/90 text-slate-200 shadow-sm">
                            <i class="fa-solid fa-lock text-[10px]"></i>
                            Voting Ditutup
                        </span>
                    @endif
                </div>
            </div>

            <!-- Right Event Info -->
            <div class="lg:col-span-7 p-6 sm:p-8 lg:p-9 flex flex-col justify-between gap-6">
                <div class="space-y-3.5">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($event->price > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-gold-50 text-gold-800 border border-gold-200/80">
                                <i class="fa-solid fa-coins text-gold-600 text-[11px]"></i>
                                <span>Rp {{ number_format($event->price, 0, ',', '.') }} / suara</span>
                            </span>
                        @elseif($event->voting_type === 'public_email')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                <i class="fa-solid fa-envelope-circle-check text-[11px]"></i>
                                <span>Verifikasi OTP Email</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-sapphire-50 text-sapphire-700 border border-sapphire-200/80">
                                <i class="fa-solid fa-ticket text-[11px]"></i>
                                <span>Verifikasi Token Khusus</span>
                            </span>
                        @endif

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                            <i class="fa-solid fa-users text-[10px] text-slate-500"></i>
                            <span>{{ $event->candidates->count() }} Kandidat</span>
                        </span>

                        @if($event->categories->isNotEmpty())
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                                <i class="fa-solid fa-layer-group text-[10px] text-slate-500"></i>
                                <span>{{ $event->categories->count() }} Kategori</span>
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight leading-snug">
                        {{ $event->title }}
                    </h1>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ $event->description ?: 'Silakan pelajari profil masing-masing kandidat di bawah ini dan berikan hak suara Anda secara bijak.' }}
                    </p>
                </div>

                <!-- Schedule & Results Link -->
                <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3 text-xs text-slate-600">
                        <div class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200/80 text-gold-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                        <div>
                            <span class="text-[11px] text-slate-400 font-semibold block">Jadwal Pelaksanaan</span>
                            <span class="font-bold text-slate-900">
                                {{ $event->start_time ? $event->start_time->format('d M Y') : 'Dibuka Sekarang' }}
                                &mdash;
                                {{ $event->end_time ? $event->end_time->format('d M Y, H:i') . ' WIB' : 'Selesai' }}
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('event.results', $event->slug) }}" class="px-4 py-2.5 rounded-xl bg-[#162750] hover:bg-[#1e3468] text-white text-xs font-bold inline-flex items-center justify-center gap-2 self-start sm:self-auto transition-colors">
                        <i class="fa-solid fa-chart-simple text-gold-300"></i>
                        <span>Lihat Hasil Real-Time</span>
                        <i class="fa-solid fa-arrow-right text-[10px] opacity-75"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Ballot Candidates Section -->
    <section class="space-y-8">
        <div class="text-center max-w-xl mx-auto space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-gold-50 border border-gold-200/80 text-[11px] font-bold uppercase tracking-widest text-gold-800">
                Surat Suara Digital
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">Pilih Kandidat Favorit Anda</h2>
            <p class="text-xs sm:text-sm text-slate-500">Pelajari profil kandidat dan klik tombol pilih untuk menyalurkan hak suara Anda.</p>
        </div>

        @if($event->categories->isNotEmpty() || $event->candidates->count() > 3)
            <div class="flex flex-col items-center gap-3.5">
                @if($event->categories->isNotEmpty())
                    <div id="event-category-tabs" class="inline-flex flex-wrap items-center justify-center gap-1.5 p-1.5 rounded-2xl bg-slate-100/90 border border-slate-200/70">
                        <button
                            type="button"
                            data-cat-tab="all"
                            onclick="filterEventCategory('all', '')"
                            class="cat-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer bg-white text-slate-950 shadow-xs"
                        >
                            Semua Kategori ({{ $event->candidates->count() }})
                        </button>
                        @foreach($event->categories as $category)
                            @php $catCount = $event->candidates->where('category_id', $category->id)->count(); @endphp
                            <button
                                type="button"
                                data-cat-tab="{{ $category->slug }}"
                                onclick="filterEventCategory('{{ $category->slug }}', '{{ route('event.results.category', ['slug' => $event->slug, 'categorySlug' => $category->slug]) }}')"
                                class="cat-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer text-slate-600 hover:text-slate-900"
                            >
                                {{ $category->name }} ({{ $catCount }})
                            </button>
                        @endforeach
                    </div>

                    <a
                        id="category-results-shortcut"
                        href="{{ route('event.results', $event->slug) }}"
                        class="hidden text-xs font-bold text-gold-700 hover:text-gold-800 inline-flex items-center gap-1.5 transition-colors"
                    >
                        <i class="fa-solid fa-chart-simple text-[11px]"></i>
                        <span id="category-results-shortcut-label">Lihat Hasil Kategori Ini</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                @endif

                @if($event->candidates->count() > 3)
                    <div class="relative w-full max-w-sm">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input
                            type="text"
                            id="candidate-search-input"
                            oninput="filterCandidateSearch(this.value)"
                            placeholder="Cari nama atau nomor urut kandidat..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/15 transition"
                        >
                    </div>
                @endif
            </div>
        @endif

        @if($event->candidates->isEmpty())
            <div class="bg-white border border-slate-200/90 rounded-3xl p-14 text-center max-w-md mx-auto space-y-3 shadow-xs">
                <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-200 text-slate-400 flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-solid fa-users-slash"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Belum Ada Kandidat</h3>
                <p class="text-xs text-slate-500">Panitia penyelenggara belum menambahkan daftar kandidat pada event ini.</p>
            </div>
        @else
            @php
                $candCount = $event->candidates->count();
                $gridClasses = $candCount === 1
                    ? 'max-w-md mx-auto grid-cols-1'
                    : ($candCount === 2 ? 'max-w-4xl mx-auto grid-cols-1 md:grid-cols-2' : 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3');
            @endphp

            <div id="event-candidates-grid" class="grid {{ $gridClasses }} gap-7">
                @foreach($event->candidates as $idx => $candidate)
                    <article
                        data-candidate-category="{{ $candidate->category ? $candidate->category->slug : 'uncategorized' }}"
                        data-candidate-search="{{ strtolower($candidate->name . ' ' . sprintf('%02d', $candidate->candidate_number) . ' ' . $candidate->candidate_number) }}"
                        class="candidate-ballot-card bg-white border border-slate-200/90 hover:border-gold-300 rounded-3xl overflow-hidden flex flex-col justify-between shadow-sm hover:shadow-xl hover:shadow-slate-900/[0.06] hover:-translate-y-1 transition-all duration-300 group"
                        data-reveal
                        data-reveal-delay="{{ ($idx % 3) * 70 }}"
                    >
                        <!-- Candidate Photo -->
                        <div class="relative aspect-[16/11] w-full bg-slate-100 overflow-hidden flex-shrink-0">
                            @if($candidate->photo)
                                <img
                                    src="{{ asset($candidate->photo) }}"
                                    alt="{{ $candidate->name }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-105"
                                >
                            @else
                                <div class="w-full h-full bg-gradient-to-tr from-slate-100 via-white to-gold-50 flex items-center justify-center">
                                    <i class="fa-solid fa-user-tie text-6xl text-slate-300"></i>
                                </div>
                            @endif

                            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-slate-950/60 via-slate-950/15 to-transparent pointer-events-none"></div>

                            <!-- Ballot Number Emblem -->
                            <div class="absolute top-4 left-4">
                                <div class="px-3 py-1.5 rounded-xl bg-[#162750]/95 text-white border border-white/15 shadow-md flex items-center gap-1.5">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-gold-300">No.</span>
                                    <span class="text-sm font-extrabold font-mono leading-none">{{ sprintf('%02d', $candidate->candidate_number) }}</span>
                                </div>
                            </div>

                            @if($candidate->category)
                                <div class="absolute top-4 right-4">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-white/95 text-gold-800 text-[10px] font-extrabold shadow-sm max-w-[160px] truncate">
                                        <i class="fa-solid fa-tag text-[9px] text-gold-600"></i>
                                        <span class="truncate">{{ $candidate->category->name }}</span>
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Candidate Details -->
                        <div class="p-6 flex-grow flex flex-col justify-between gap-5">
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-gold-700">
                                        Kandidat {{ sprintf('%02d', $candidate->candidate_number) }}
                                    </span>
                                    @if($candidate->description && strlen($candidate->description) > 110)
                                        <button
                                            type="button"
                                            onclick="openProfileModal({{ $candidate->id }}, '{{ addslashes($candidate->name) }}', '{{ sprintf('%02d', $candidate->candidate_number) }}', '{{ $candidate->photo ? asset($candidate->photo) : '' }}', '{{ addslashes($candidate->category->name ?? '') }}', {{ json_encode($candidate->description) }})"
                                            class="text-[11px] font-bold text-[#162750] hover:text-gold-700 transition-colors cursor-pointer"
                                        >
                                            Detail profil &rarr;
                                        </button>
                                    @endif
                                </div>

                                <h3 class="text-lg sm:text-xl font-extrabold text-slate-950 leading-snug group-hover:text-[#162750] transition-colors">
                                    {{ $candidate->name }}
                                </h3>

                                <p class="text-xs sm:text-[13px] text-slate-600 line-clamp-3 leading-relaxed whitespace-pre-line">
                                    {{ $candidate->description ?: 'Kandidat resmi peserta pemilihan.' }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-slate-100">
                                @if($event->isOpen())
                                    <button
                                        type="button"
                                        onclick="openVotingModal({{ $candidate->id }}, '{{ addslashes($candidate->name) }}', '{{ sprintf('%02d', $candidate->candidate_number) }}', '{{ $candidate->photo ? asset($candidate->photo) : '' }}', '{{ addslashes($candidate->category->name ?? '') }}')"
                                        class="btn-gold w-full py-3.5 px-5 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-2 cursor-pointer"
                                    >
                                        <i class="fa-solid fa-check-to-slot"></i>
                                        <span>Pilih Kandidat {{ sprintf('%02d', $candidate->candidate_number) }}</span>
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        disabled
                                        class="w-full py-3.5 px-5 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 text-xs font-bold cursor-not-allowed"
                                    >
                                        Pemungutan Suara Ditutup
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

</div>
@endsection

@push('modals')
<!-- ==================== CANDIDATE FULL PROFILE MODAL ==================== -->
<div
    id="profile-modal"
    class="modal-backdrop fixed inset-0 z-[95] overflow-y-auto bg-slate-950/60"
>
    <div class="min-h-full flex items-center justify-center p-4" onclick="if(event.target === this) closeProfileModal()">
        <div class="modal-panel w-full max-w-lg bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-200">
            <div class="relative h-56 bg-slate-100 overflow-hidden">
                <img id="profile-modal-img" src="" alt="Foto Kandidat" class="w-full h-full object-cover object-top hidden">
                <div id="profile-modal-placeholder" class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-300">
                    <i class="fa-solid fa-user-tie text-5xl"></i>
                </div>
                <button
                    type="button"
                    onclick="closeProfileModal()"
                    aria-label="Tutup profil"
                    class="absolute top-3.5 right-3.5 w-9 h-9 rounded-full bg-white/95 hover:bg-white text-slate-700 flex items-center justify-center shadow-md cursor-pointer"
                >
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
                <div class="absolute bottom-3.5 left-4 flex items-center gap-2">
                    <span class="px-3 py-1 rounded-lg bg-[#162750] text-white text-xs font-extrabold font-mono">
                        NO. <span id="profile-modal-num">01</span>
                    </span>
                    <span id="profile-modal-cat" class="hidden px-2.5 py-1 rounded-lg bg-white/95 text-gold-800 text-[11px] font-bold"></span>
                </div>
            </div>

            <div class="p-6 space-y-4">
                <h3 id="profile-modal-name" class="text-xl font-extrabold text-slate-950">Nama Kandidat</h3>
                <div id="profile-modal-desc" class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line max-h-60 overflow-y-auto pr-1"></div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeProfileModal()" class="btn-soft px-4 py-2.5 rounded-xl text-xs font-bold cursor-pointer">
                        Tutup
                    </button>
                    @if($event->isOpen())
                        <button type="button" id="profile-modal-vote-btn" class="btn-gold px-5 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-check-to-slot"></i>
                            <span>Pilih Kandidat Ini</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== SMOOTH VOTING CONFIRMATION MODAL ==================== -->
<div
    id="voting-modal"
    class="modal-backdrop fixed inset-0 z-[100] overflow-y-auto bg-slate-950/65 backdrop-blur-sm"
>
    <div class="min-h-full flex items-center justify-center p-4" onclick="if(event.target === this) closeVotingModal()">
        <div class="modal-panel w-full max-w-[430px] bg-white rounded-3xl p-5 sm:p-6 shadow-2xl border border-slate-200/90 relative">

            <!-- Modal Header -->
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-gold-50 text-gold-800 border border-gold-200">
                        <i class="fa-solid fa-circle-check text-gold-600"></i>
                        <span>Konfirmasi Hak Suara</span>
                    </span>
                    <h3 class="text-lg font-extrabold text-slate-950 mt-1 tracking-tight">Tentukan Dukungan Anda</h3>
                </div>
                <button
                    type="button"
                    onclick="closeVotingModal()"
                    aria-label="Tutup dialog"
                    class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-900 flex items-center justify-center transition-colors cursor-pointer flex-shrink-0"
                >
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>

            <!-- Candidate Selected Preview -->
            <div class="flex items-center gap-3 p-3 rounded-2xl bg-gradient-to-r from-gold-50/90 via-gold-50/40 to-white border border-gold-200/80 mb-4">
                <div class="w-12 h-12 rounded-xl overflow-hidden border-2 border-gold-500/60 bg-white flex-shrink-0 flex items-center justify-center shadow-xs">
                    <img id="modal-candidate-img" src="" alt="Foto Kandidat" class="w-full h-full object-cover hidden">
                    <div id="modal-candidate-placeholder" class="w-full h-full flex items-center justify-center bg-gold-50 text-gold-700">
                        <i class="fa-solid fa-user-tie text-base"></i>
                    </div>
                </div>
                <div class="min-w-0 flex-grow">
                    <div class="flex items-center gap-1.5 mb-0.5 flex-wrap">
                        <span class="px-2 py-0.5 rounded-md bg-slate-900 text-white text-[10px] font-extrabold font-mono">
                            NO. <span id="modal-candidate-num">01</span>
                        </span>
                        <span id="modal-candidate-category" class="hidden px-2 py-0.5 rounded-md bg-gold-100 text-gold-800 text-[10px] font-extrabold"></span>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-gold-700">Pilihan Anda</span>
                    </div>
                    <h4 id="modal-candidate-name" class="text-sm font-extrabold text-slate-950 truncate">Nama Kandidat</h4>
                    <p class="text-[11px] text-slate-500 truncate">{{ $event->title }}</p>
                </div>
            </div>

            <!-- Voting Form -->
            <form action="{{ route('event.vote', $event->slug) }}" method="POST" id="main-vote-form" class="space-y-3.5">
                @csrf
                <input type="hidden" name="candidate_id" id="hidden-candidate-id" value="">
                <input type="hidden" name="voting_type" value="{{ $event->voting_type }}">

                @if($event->price > 0)
                    <!-- Voter Name -->
                    <div class="space-y-1">
                        <label for="voter-name" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600">Nama Lengkap Pendukung</label>
                        <div class="relative">
                            <i class="fa-regular fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                            <input
                                type="text"
                                name="name"
                                id="voter-name"
                                required
                                value="{{ auth()->check() ? auth()->user()->name : old('name') }}"
                                placeholder="Masukkan nama Anda..."
                                class="input-modern w-full pl-9 pr-3.5 py-2.5 rounded-xl text-sm font-semibold"
                            >
                        </div>
                    </div>

                    <!-- Price + Quantity Stepper -->
                    <div class="grid grid-cols-12 gap-2.5 items-stretch">
                        <div class="col-span-5 p-2 rounded-xl bg-slate-50 border border-slate-200/80 flex flex-col justify-center text-center">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Harga / Suara</span>
                            <span class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                        </div>

                        <div class="col-span-7 flex items-center justify-between p-1.5 rounded-xl bg-slate-50 border border-slate-200/90">
                            <button
                                type="button"
                                onclick="decrementVotes()"
                                class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center shadow-2xs transition-colors cursor-pointer"
                            >
                                <i class="fa-solid fa-minus text-xs"></i>
                            </button>
                            <input
                                type="number"
                                name="quantity"
                                id="vote-quantity"
                                required
                                min="1"
                                value="1"
                                onchange="updateTotalPayment()"
                                oninput="updateTotalPayment()"
                                class="w-14 text-center font-extrabold text-base text-slate-950 bg-transparent focus:outline-none font-mono"
                            >
                            <button
                                type="button"
                                onclick="incrementVotes()"
                                class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-center shadow-2xs transition-colors cursor-pointer"
                            >
                                <i class="fa-solid fa-plus text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Quick Multipliers -->
                    @php $multipliers = [1, 2, 5, 10, 20, 50]; @endphp
                    <div class="space-y-1">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600">Paket Dukungan Cepat</label>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach($multipliers as $mult)
                                <button
                                    type="button"
                                    onclick="setVotes({{ $mult }})"
                                    data-qty="{{ $mult }}"
                                    class="quick-vote-btn py-1.5 px-2 rounded-xl border border-slate-200 bg-white hover:border-gold-400 text-center transition-all cursor-pointer flex flex-col items-center justify-center"
                                >
                                    <span class="text-xs font-extrabold text-slate-900 leading-tight">
                                        Rp {{ number_format(($event->price * $mult) / 1000, ($event->price * $mult) % 1000 === 0 ? 0 : 1, ',', '.') }}rb
                                    </span>
                                    <span class="quick-qty-tag text-[10px] font-bold text-slate-400">{{ $mult }} Suara</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Total Summary -->
                    <div class="p-3 rounded-2xl bg-slate-900 text-white flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Total Tagihan QRIS</span>
                            <span id="summary-qty-text" class="text-xs font-semibold text-gold-300">1 Suara Terpilih</span>
                        </div>
                        <span id="total-payment-display" class="text-lg font-extrabold text-white font-mono">
                            Rp {{ number_format($event->price, 0, ',', '.') }}
                        </span>
                    </div>

                @elseif($event->voting_type === 'public_email')
                    <!-- Email + OTP -->
                    <div class="space-y-1">
                        <label for="voter-email" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600">Alamat Email Aktif</label>
                        <div class="flex gap-2">
                            <div class="relative flex-grow">
                                <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                                <input
                                    type="email"
                                    name="email"
                                    id="voter-email"
                                    required
                                    value="{{ auth()->check() ? auth()->user()->email : old('email') }}"
                                    placeholder="nama@email.com"
                                    class="input-modern w-full pl-9 pr-3 py-2.5 rounded-xl text-sm font-medium"
                                >
                            </div>
                            <button
                                type="button"
                                id="otp-btn"
                                onclick="requestOTP()"
                                class="btn-navy px-4 rounded-xl text-xs font-bold whitespace-nowrap cursor-pointer"
                            >
                                Kirim OTP
                            </button>
                        </div>
                    </div>

                    <!-- Dev Mode OTP Helper -->
                    <div id="debug-otp-toast" class="hidden p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
                        <span class="font-bold">Mode Lokal OTP:</span>
                        <code id="debug-otp-code" class="font-mono font-extrabold text-sm ml-1 px-2 py-0.5 rounded bg-white border border-amber-300"></code>
                    </div>

                    <div class="space-y-1">
                        <label for="voter-otp" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600">6 Digit Kode OTP</label>
                        <input
                            type="text"
                            name="otp"
                            id="voter-otp"
                            required
                            maxlength="6"
                            placeholder="••••••"
                            class="input-modern w-full py-2.5 px-4 rounded-xl text-center font-mono font-extrabold tracking-[0.4em] text-base"
                        >
                    </div>

                @else
                    <!-- Private Token Input -->
                    <div class="space-y-1">
                        <label for="voter-token" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600">Kode Token Pemilih</label>
                        <div class="relative">
                            <i class="fa-solid fa-ticket absolute left-3.5 top-1/2 -translate-y-1/2 text-gold-600 text-xs pointer-events-none"></i>
                            <input
                                type="text"
                                name="token"
                                id="voter-token"
                                required
                                placeholder="VT-XXXXXX"
                                class="input-modern w-full pl-9 pr-4 py-2.5 rounded-xl text-center font-mono font-extrabold uppercase tracking-widest text-sm"
                            >
                        </div>
                        <p class="text-[11px] text-slate-400">Masukkan kode token sekali pakai yang diberikan oleh panitia pemilihan.</p>
                    </div>
                @endif

                <div id="modal-error" class="hidden p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold text-center"></div>

                <!-- Submit CTA -->
                <button
                    type="submit"
                    id="vote-submit-btn"
                    class="btn-gold w-full py-3 px-6 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center gap-2 cursor-pointer"
                >
                    @if($event->price > 0)
                        <i class="fa-solid fa-qrcode"></i>
                        <span>Lanjutkan Pembayaran QRIS</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    @else
                        <i class="fa-solid fa-check-to-slot"></i>
                        <span>Kirim Suara Sekarang</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    @endif
                </button>

                <div class="text-center">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-400">
                        <i class="fa-solid fa-shield-halved text-emerald-600 text-[10px]"></i>
                        <span>Suara dienkripsi & diverifikasi otomatis oleh sistem eVoters.id</span>
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush

@section('scripts')
<script>
    let activeCategorySlug = 'all';
    let activeSearchQuery = '';

    function applyCandidateFilters() {
        const cards = document.querySelectorAll('.candidate-ballot-card');
        cards.forEach((card) => {
            const cat = card.getAttribute('data-candidate-category');
            const searchStr = card.getAttribute('data-candidate-search') || '';
            const matchCat = activeCategorySlug === 'all' || cat === activeCategorySlug;
            const matchSearch = !activeSearchQuery || searchStr.includes(activeSearchQuery);
            if (matchCat && matchSearch) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    }

    function filterCandidateSearch(q) {
        activeSearchQuery = (q || '').trim().toLowerCase();
        applyCandidateFilters();
    }

    function filterEventCategory(slug, resultsUrl) {
        activeCategorySlug = slug;
        applyCandidateFilters();

        const tabs = document.querySelectorAll('.cat-tab-btn');
        tabs.forEach((btn) => {
            const isActive = btn.getAttribute('data-cat-tab') === slug;
            btn.className = isActive
                ? 'cat-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer bg-white text-slate-950 shadow-xs'
                : 'cat-tab-btn px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer text-slate-600 hover:text-slate-900';
        });

        const shortcut = document.getElementById('category-results-shortcut');
        if (shortcut) {
            if (slug !== 'all' && resultsUrl) {
                shortcut.href = resultsUrl;
                shortcut.classList.remove('hidden');
            } else {
                shortcut.classList.add('hidden');
            }
        }
    }

    function openProfileModal(candidateId, candidateName, candidateNum, candidatePhoto, candidateCategory, description) {
        document.getElementById('profile-modal-name').textContent = candidateName;
        document.getElementById('profile-modal-num').textContent = candidateNum;
        document.getElementById('profile-modal-desc').textContent = description || 'Kandidat resmi peserta pemilihan.';

        const catEl = document.getElementById('profile-modal-cat');
        if (catEl) {
            if (candidateCategory) {
                catEl.textContent = candidateCategory;
                catEl.classList.remove('hidden');
            } else {
                catEl.classList.add('hidden');
            }
        }

        const imgEl = document.getElementById('profile-modal-img');
        const placeholderEl = document.getElementById('profile-modal-placeholder');
        if (candidatePhoto) {
            imgEl.src = candidatePhoto;
            imgEl.classList.remove('hidden');
            placeholderEl.classList.add('hidden');
        } else {
            imgEl.src = '';
            imgEl.classList.add('hidden');
            placeholderEl.classList.remove('hidden');
        }

        const voteBtn = document.getElementById('profile-modal-vote-btn');
        if (voteBtn) {
            voteBtn.onclick = () => {
                closeProfileModal();
                openVotingModal(candidateId, candidateName, candidateNum, candidatePhoto, candidateCategory);
            };
        }

        document.getElementById('profile-modal').classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeProfileModal() {
        const modal = document.getElementById('profile-modal');
        if (modal) modal.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const initialCat = new URLSearchParams(window.location.search).get('category');
        if (initialCat) {
            const matchingBtn = document.querySelector(`.cat-tab-btn[data-cat-tab="${CSS.escape(initialCat)}"]`);
            if (matchingBtn) matchingBtn.click();
        }
    });

    function openVotingModal(candidateId, candidateName, candidateNum, candidatePhoto, candidateCategory = '') {
        document.getElementById('hidden-candidate-id').value = candidateId;
        document.getElementById('modal-candidate-name').innerText = candidateName;
        document.getElementById('modal-candidate-num').innerText = candidateNum;

        const catBadge = document.getElementById('modal-candidate-category');
        if (catBadge) {
            if (candidateCategory && candidateCategory.trim() !== '') {
                catBadge.innerText = candidateCategory;
                catBadge.classList.remove('hidden');
            } else {
                catBadge.innerText = '';
                catBadge.classList.add('hidden');
            }
        }

        const imgEl = document.getElementById('modal-candidate-img');
        const placeholderEl = document.getElementById('modal-candidate-placeholder');
        if (candidatePhoto && candidatePhoto.trim() !== '') {
            imgEl.src = candidatePhoto;
            imgEl.classList.remove('hidden');
            if (placeholderEl) placeholderEl.classList.add('hidden');
        } else {
            imgEl.src = '';
            imgEl.classList.add('hidden');
            if (placeholderEl) placeholderEl.classList.remove('hidden');
        }

        const modal = document.getElementById('voting-modal');
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';

        updateTotalPayment();
    }

    function closeVotingModal() {
        const modal = document.getElementById('voting-modal');
        modal.classList.remove('is-open');
        document.body.style.overflow = '';

        const errorDiv = document.getElementById('modal-error');
        if (errorDiv) errorDiv.classList.add('hidden');

        const otpInput = document.getElementById('voter-otp');
        if (otpInput) otpInput.value = '';

        const tokenInput = document.getElementById('voter-token');
        if (tokenInput) tokenInput.value = '';

        const qtyInput = document.getElementById('vote-quantity');
        if (qtyInput) {
            qtyInput.value = '1';
            updateTotalPayment();
        }

        const debugToast = document.getElementById('debug-otp-toast');
        if (debugToast) debugToast.classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeVotingModal();
            closeProfileModal();
        }
    });

    function incrementVotes() {
        const input = document.getElementById('vote-quantity');
        if (input) {
            input.value = parseInt(input.value || 0) + 1;
            updateTotalPayment();
        }
    }

    function decrementVotes() {
        const input = document.getElementById('vote-quantity');
        if (input) {
            const val = parseInt(input.value || 0);
            if (val > 1) {
                input.value = val - 1;
                updateTotalPayment();
            }
        }
    }

    function updateQuickVotePills(qty) {
        const pills = document.querySelectorAll('.quick-vote-btn');
        pills.forEach(pill => {
            const pillQty = parseInt(pill.getAttribute('data-qty'));
            const tag = pill.querySelector('.quick-qty-tag');
            if (pillQty === qty) {
                pill.className = 'quick-vote-btn py-1.5 px-2 rounded-xl border-2 border-gold-500 bg-gold-50/90 text-center transition-all cursor-pointer flex flex-col items-center justify-center shadow-xs';
                if (tag) tag.className = 'quick-qty-tag text-[10px] font-extrabold text-gold-700';
            } else {
                pill.className = 'quick-vote-btn py-1.5 px-2 rounded-xl border border-slate-200 bg-white hover:border-gold-400 text-center transition-all cursor-pointer flex flex-col items-center justify-center';
                if (tag) tag.className = 'quick-qty-tag text-[10px] font-bold text-slate-400';
            }
        });
    }

    function setVotes(qty) {
        const input = document.getElementById('vote-quantity');
        if (input) {
            input.value = qty;
            updateTotalPayment();
        }
    }

    function updateTotalPayment() {
        const input = document.getElementById('vote-quantity');
        if (!input) return;
        const val = Math.max(1, parseInt(input.value || 1));
        input.value = val;
        const price = {{ $event->price ?? 0 }};
        const total = val * price;

        const formatted = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        const totalEl = document.getElementById('total-payment-display');
        if (totalEl) totalEl.textContent = formatted;

        const summaryQty = document.getElementById('summary-qty-text');
        if (summaryQty) summaryQty.textContent = val + ' Suara Terpilih';

        updateQuickVotePills(val);
    }

    function requestOTP() {
        const email = document.getElementById('voter-email').value.trim();
        const errorDiv = document.getElementById('modal-error');
        const otpBtn = document.getElementById('otp-btn');

        if (!email) {
            errorDiv.innerText = 'Masukkan alamat email aktif terlebih dahulu.';
            errorDiv.classList.remove('hidden');
            return;
        }

        errorDiv.classList.add('hidden');
        otpBtn.disabled = true;
        otpBtn.innerText = 'Mengirim...';

        fetch(`{{ url('/event/' . $event->slug . '/otp') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ email: email })
        })
        .then(response => response.json())
        .then(data => {
            otpBtn.disabled = false;
            otpBtn.innerText = 'Kirim OTP';

            if (data.success) {
                if (window.showAppToast) {
                    window.showAppToast(data.message, 'success');
                }
                if (data.mock) {
                    const debugToast = document.getElementById('debug-otp-toast');
                    const debugCode = document.getElementById('debug-otp-code');
                    if (debugToast && debugCode) {
                        debugCode.innerText = data.mock;
                        debugToast.classList.remove('hidden');
                    }
                }
            } else {
                errorDiv.innerText = data.message;
                errorDiv.classList.remove('hidden');
            }
        })
        .catch(() => {
            otpBtn.disabled = false;
            otpBtn.innerText = 'Kirim OTP';
            errorDiv.innerText = 'Gagal menghubungi server untuk mengirim OTP.';
            errorDiv.classList.remove('hidden');
        });
    }

    const voteForm = document.getElementById('main-vote-form');
    if (voteForm) {
        voteForm.addEventListener('submit', function () {
            const submitBtn = document.getElementById('vote-submit-btn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i><span>Memproses Suara...</span>';
            }
        });
    }
</script>
@endsection
