@extends('layouts.cms')

@section('title', 'Generator Poster & QR Code — eVoters CMS')
@section('page_title', 'Studio Poster & QR Code eVoters')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- Top Intro -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold text-slate-950">Desain Poster &amp; QR Code Berlogo eVoters</h2>
            <p class="text-xs text-slate-500 mt-0.5">Unggah 1 template poster event, atur posisi kotak QR sekali saja, lalu unduh poster QR berbeda untuk setiap tim peserta.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        <!-- LEFT CONTROLS (6 cols) -->
        <div class="lg:col-span-6 space-y-5">

            <!-- STEP 1: Target Page / Team -->
            <div class="surface-card rounded-3xl p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">1. Tujuan QR Code</span>
                    <span class="text-[11px] text-slate-400 font-medium">Link otomatis berubah per tim</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <button type="button" data-qr-mode="team" onclick="setQrMode('team')" class="qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-slate-900 text-white border-slate-900">
                        <i class="fa-solid fa-users mr-1"></i> Per Tim
                    </button>
                    <button type="button" data-qr-mode="event" onclick="setQrMode('event')" class="qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400">
                        <i class="fa-solid fa-calendar-check mr-1"></i> Event
                    </button>
                    <button type="button" data-qr-mode="results" onclick="setQrMode('results')" class="qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400">
                        <i class="fa-solid fa-chart-simple mr-1"></i> Hasil
                    </button>
                    <button type="button" data-qr-mode="custom" onclick="setQrMode('custom')" class="qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400">
                        <i class="fa-solid fa-link mr-1"></i> Custom
                    </button>
                </div>

                <!-- Event / Team / Category Pickers -->
                <div id="picker-event-wrap" class="space-y-3">
                    <div class="space-y-1">
                        <label for="qr-event-select" class="block text-xs font-bold text-slate-700">Pilih Event</label>
                        <select id="qr-event-select" onchange="onEventChange()" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold">
                            @forelse($events as $ev)
                                <option value="{{ $ev->id }}">{{ $ev->title }}</option>
                            @empty
                                <option value="">— Belum ada event —</option>
                            @endforelse
                        </select>
                    </div>

                    <div id="picker-team-wrap" class="space-y-1">
                        <div class="flex items-center justify-between">
                            <label for="qr-team-select" class="block text-xs font-bold text-slate-700">Pilih Tim / Sekolah</label>
                            <div class="flex items-center gap-1">
                                <button type="button" onclick="stepTeam(-1)" title="Tim Sebelumnya" class="w-6 h-6 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center text-[10px] cursor-pointer">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <button type="button" onclick="stepTeam(1)" title="Tim Berikutnya" class="w-6 h-6 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center text-[10px] cursor-pointer">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                        <select id="qr-team-select" onchange="applySelectionToUrl()" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold"></select>
                    </div>

                    <div id="picker-category-wrap" class="hidden space-y-1">
                        <label for="qr-category-select" class="block text-xs font-bold text-slate-700">Pilih Kategori Grafik</label>
                        <select id="qr-category-select" onchange="applySelectionToUrl()" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold"></select>
                    </div>
                </div>

                <!-- Custom Quick Links -->
                <div id="picker-custom-wrap" class="hidden space-y-2">
                    <span class="block text-xs font-bold text-slate-700">Pintasan Halaman</span>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($staticPages as $sp)
                            <button
                                type="button"
                                data-url="{{ $sp['url'] }}"
                                data-label="{{ $sp['label'] }}"
                                onclick="fillCustomUrl(this.dataset.url, this.dataset.label)"
                                class="px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-gold-50 border border-slate-200 hover:border-gold-300 text-xs font-semibold text-slate-700 transition-colors cursor-pointer"
                            >
                                {{ $sp['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- URL Field (only visible in Custom mode; auto-resolved for Event / Team / Results) -->
                <div id="qr-url-field-wrap" class="hidden space-y-1">
                    <label for="qr-target-url" class="block text-[11px] font-bold text-slate-500">URL Tujuan QR (Kustom)</label>
                    <div class="flex items-center gap-2">
                        <input
                            type="url"
                            id="qr-target-url"
                            value="{{ $events->first() ? route('event.show', $events->first()->slug) : route('home') }}"
                            oninput="scheduleRenderQr()"
                            placeholder="https://e-voters.id/..."
                            class="input-modern w-full px-3 py-2 rounded-xl text-xs font-mono text-slate-800"
                        >
                        <a id="qr-open-url-btn" href="{{ route('home') }}" target="_blank" title="Buka Tautan" class="btn-soft px-3 py-2 rounded-xl text-xs font-bold flex-shrink-0">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Poster Template Upload & Layout -->
            <div class="surface-card rounded-3xl p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">2. Template Poster Event</span>
                    <button type="button" id="btn-remove-template" onclick="clearTemplateImage()" class="hidden text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">
                        Hapus Template
                    </button>
                </div>

                <label for="qr-template-file" class="flex items-center justify-between gap-3 p-3.5 rounded-2xl border-2 border-dashed border-slate-300 hover:border-gold-500 bg-slate-50/70 hover:bg-gold-50/30 transition-colors cursor-pointer">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#162750] text-gold-300 flex items-center justify-center flex-shrink-0">
                            <i class="fa-regular fa-image text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <p id="template-file-label" class="text-xs font-extrabold text-slate-900 truncate">Unggah Foto Template Poster Event (JPG / PNG)</p>
                            <p class="text-[11px] text-slate-500">Resolusi asli poster tetap terjaga. Kosongkan jika hanya ingin kartu QR.</p>
                        </div>
                    </div>
                    <span class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px] font-bold text-slate-700 flex-shrink-0">Pilih Foto</span>
                    <input type="file" id="qr-template-file" accept="image/*" onchange="handleTemplateUpload(event)" class="hidden">
                </label>

                <!-- QR Card Style -->
                <div class="space-y-1.5">
                    <span class="block text-xs font-bold text-slate-700">Gaya Kotak QR</span>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" data-card-style="horizontal" onclick="setCardStyle('horizontal')" class="qr-style-btn px-2.5 py-2 rounded-xl text-[11px] font-bold border transition-all cursor-pointer bg-[#162750] text-white border-[#162750]">
                            Poster Samping
                        </button>
                        <button type="button" data-card-style="vertical" onclick="setCardStyle('vertical')" class="qr-style-btn px-2.5 py-2 rounded-xl text-[11px] font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400">
                            Kartu Vertikal
                        </button>
                        <button type="button" data-card-style="qr_only" onclick="setCardStyle('qr_only')" class="qr-style-btn px-2.5 py-2 rounded-xl text-[11px] font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400">
                            QR Polos Saja
                        </button>
                    </div>
                </div>

                <!-- Position & Size Sliders (active when template uploaded) -->
                <div id="template-position-controls" class="hidden space-y-3 pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700">Posisi &amp; Ukuran Kotak QR di Poster</span>
                        <span class="text-[11px] text-gold-700 font-semibold"><i class="fa-solid fa-up-down-left-right mr-1"></i>Bisa geser langsung di preview</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="space-y-1">
                            <div class="flex justify-between text-[11px] font-semibold text-slate-600">
                                <span>Kiri – Kanan (X)</span>
                                <span id="val-pos-x" class="font-mono font-bold">57%</span>
                            </div>
                            <input type="range" id="qr-pos-x" min="2" max="90" value="57" oninput="onSliderChange()" class="w-full accent-[#162750] cursor-pointer">
                        </div>
                        <div class="space-y-1">
                            <div class="flex justify-between text-[11px] font-semibold text-slate-600">
                                <span>Atas – Bawah (Y)</span>
                                <span id="val-pos-y" class="font-mono font-bold">70%</span>
                            </div>
                            <input type="range" id="qr-pos-y" min="2" max="90" value="70" oninput="onSliderChange()" class="w-full accent-[#162750] cursor-pointer">
                        </div>
                        <div class="space-y-1">
                            <div class="flex justify-between text-[11px] font-semibold text-slate-600">
                                <span>Ukuran QR</span>
                                <span id="val-qr-scale" class="font-mono font-bold">40%</span>
                            </div>
                            <input type="range" id="qr-scale" min="15" max="85" value="40" oninput="onSliderChange()" class="w-full accent-[#162750] cursor-pointer">
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Text & Branding -->
            <div class="surface-card rounded-3xl p-5 sm:p-6 space-y-4">
                <span class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">3. Teks Label &amp; Warna</span>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="qr-label-title" class="block text-xs font-bold text-slate-700">Judul Kartu QR</label>
                        <input
                            type="text"
                            id="qr-label-title"
                            value="VOTING TIM FAVORIT"
                            oninput="scheduleRenderQr()"
                            placeholder="VOTING TIM FAVORIT"
                            class="input-modern w-full px-3.5 py-2 rounded-xl text-xs font-bold"
                        >
                    </div>
                    <div class="space-y-1">
                        <label for="qr-label-sub" class="block text-xs font-bold text-slate-700">Teks Badge Kuning (CTA)</label>
                        <input
                            type="text"
                            id="qr-label-sub"
                            value="SCAN QR CODE UNTUK VOTE TIM TERFAVORIT ANDA!"
                            oninput="scheduleRenderQr()"
                            placeholder="SCAN QR CODE UNTUK VOTE!"
                            class="input-modern w-full px-3.5 py-2 rounded-xl text-xs font-semibold"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center pt-1">
                    <div class="space-y-1.5">
                        <span class="block text-xs font-bold text-slate-700">Warna Modul QR</span>
                        <div class="flex items-center gap-2">
                            <button type="button" data-qr-color="#0f172a" onclick="setQrColor('#0f172a')" title="Navy eVoters" class="qr-color-btn w-7 h-7 rounded-lg bg-[#0f172a] ring-2 ring-offset-2 ring-gold-500 cursor-pointer"></button>
                            <button type="button" data-qr-color="#000000" onclick="setQrColor('#000000')" title="Hitam Klasik" class="qr-color-btn w-7 h-7 rounded-lg bg-black border border-slate-200 cursor-pointer"></button>
                            <button type="button" data-qr-color="#162750" onclick="setQrColor('#162750')" title="Biru Royal" class="qr-color-btn w-7 h-7 rounded-lg bg-[#162750] border border-slate-200 cursor-pointer"></button>
                            <button type="button" data-qr-color="#8a5a10" onclick="setQrColor('#8a5a10')" title="Emas Gelap" class="qr-color-btn w-7 h-7 rounded-lg bg-[#8a5a10] border border-slate-200 cursor-pointer"></button>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" id="qr-show-logo" checked onchange="renderBrandedQr()" class="w-4 h-4 rounded accent-[#162750]">
                            <span class="text-xs font-bold text-slate-800">Logo eVoters di tengah QR</span>
                        </label>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT LIVE PREVIEW & EXPORT (6 cols) -->
        <div class="lg:col-span-6 lg:sticky lg:top-20">
            <div class="surface-card rounded-3xl p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-gold-700 block">Pratinjau Real-Time</span>
                        <h3 id="preview-heading" class="text-sm font-extrabold text-slate-950">Siap Cetak &amp; Scan (PNG HD)</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold">
                        QR Level H (30%)
                    </span>
                </div>

                <!-- Interactive Preview Canvas -->
                <div class="p-3 rounded-2xl bg-slate-100 border border-slate-200/80 flex items-center justify-center overflow-hidden">
                    <canvas
                        id="branded-qr-canvas"
                        class="max-w-full h-auto rounded-xl shadow-md bg-white touch-none"
                        style="max-height: 540px;"
                    ></canvas>
                </div>

                <div id="qr-hidden-work" class="hidden"></div>

                <!-- Primary Export Buttons -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <button type="button" onclick="downloadBrandedQr()" class="btn-gold py-3 px-4 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-download"></i>
                        <span id="btn-download-single-label">Unduh PNG HD</span>
                    </button>
                    <button type="button" onclick="copyQrUrl()" class="btn-soft py-3 px-4 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-regular fa-copy text-gold-600"></i>
                        <span>Salin Tautan QR</span>
                    </button>
                </div>

                <!-- Batch Export All Teams (visible in 'team' mode) -->
                <div id="batch-export-box" class="p-4 rounded-2xl bg-slate-900 text-white space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-extrabold text-gold-300">Generate Otomatis Semua Tim</p>
                            <p id="batch-export-desc" class="text-[11px] text-slate-300 mt-0.5">Unduh semua poster/QR tim sekaligus dengan template &amp; posisi yang sama.</p>
                        </div>
                        <button
                            type="button"
                            id="btn-batch-download"
                            onclick="downloadAllTeamsBatch()"
                            class="px-3.5 py-2 rounded-xl bg-gold-500 hover:bg-gold-400 text-slate-950 text-xs font-extrabold whitespace-nowrap transition-colors cursor-pointer flex items-center gap-1.5"
                        >
                            <i class="fa-solid fa-layer-group"></i>
                            <span>Unduh Semua Tim</span>
                        </button>
                    </div>
                    <div id="batch-progress-bar" class="hidden space-y-1">
                        <div class="flex justify-between text-[10px] font-bold text-gold-300">
                            <span id="batch-progress-text">Memproses...</span>
                            <span id="batch-progress-pct">0%</span>
                        </div>
                        <div class="w-full h-1.5 bg-white/15 rounded-full overflow-hidden">
                            <div id="batch-progress-fill" class="h-full bg-gold-400 rounded-full transition-all" style="width: 0%"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    const qrEventsData = @json($eventsPayload);
    const evotersLogoSrc = @json(asset('images/logo2.png') . '?v=20261207');

    let currentQrMode = 'team';
    let currentCardStyle = 'horizontal'; // 'horizontal' | 'vertical' | 'qr_only'
    let currentQrColor = '#0f172a';
    let renderTimer = null;

    // Brand logo image
    const logoImg = new Image();
    let logoLoaded = false;
    logoImg.crossOrigin = 'anonymous';
    logoImg.onload = () => {
        logoLoaded = true;
        renderBrandedQr();
    };
    logoImg.src = evotersLogoSrc;

    // Uploaded poster template image
    let templateImg = null;
    let templateLoaded = false;

    // Track drawn QR card bounding box on canvas for drag-to-move
    let lastCardBox = null;
    let isDraggingCard = false;
    let dragOffsetX = 0;
    let dragOffsetY = 0;

    function getSelectedEvent() {
        const id = parseInt(document.getElementById('qr-event-select')?.value || '0', 10);
        return qrEventsData.find(e => e.id === id) || null;
    }

    function getSelectedTeam() {
        const ev = getSelectedEvent();
        if (!ev) return null;
        const teamId = parseInt(document.getElementById('qr-team-select')?.value || '0', 10);
        return ev.candidates.find(c => c.id === teamId) || null;
    }

    function setQrMode(mode) {
        currentQrMode = mode;

        document.querySelectorAll('.qr-mode-btn').forEach(btn => {
            const active = btn.getAttribute('data-qr-mode') === mode;
            btn.className = active
                ? 'qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-slate-900 text-white border-slate-900'
                : 'qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400';
        });

        const eventWrap = document.getElementById('picker-event-wrap');
        const teamWrap = document.getElementById('picker-team-wrap');
        const catWrap = document.getElementById('picker-category-wrap');
        const customWrap = document.getElementById('picker-custom-wrap');
        const urlWrap = document.getElementById('qr-url-field-wrap');
        const batchBox = document.getElementById('batch-export-box');

        if (mode === 'custom') {
            eventWrap.classList.add('hidden');
            customWrap.classList.remove('hidden');
            urlWrap.classList.remove('hidden');
            batchBox.classList.add('hidden');
        } else {
            eventWrap.classList.remove('hidden');
            customWrap.classList.add('hidden');
            urlWrap.classList.add('hidden');
            teamWrap.classList.toggle('hidden', mode !== 'team');
            catWrap.classList.toggle('hidden', mode !== 'results');
            batchBox.classList.toggle('hidden', mode !== 'team');
            onEventChange();
        }
    }

    function setCardStyle(style) {
        currentCardStyle = style;
        document.querySelectorAll('.qr-style-btn').forEach(btn => {
            const active = btn.getAttribute('data-card-style') === style;
            btn.className = active
                ? 'qr-style-btn px-2.5 py-2 rounded-xl text-[11px] font-bold border transition-all cursor-pointer bg-[#162750] text-white border-[#162750]'
                : 'qr-style-btn px-2.5 py-2 rounded-xl text-[11px] font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400';
        });
        renderBrandedQr();
    }

    function onEventChange() {
        const ev = getSelectedEvent();
        const teamSelect = document.getElementById('qr-team-select');
        const catSelect = document.getElementById('qr-category-select');
        const batchDesc = document.getElementById('batch-export-desc');

        if (teamSelect) {
            teamSelect.innerHTML = '';
            if (ev && ev.candidates.length > 0) {
                ev.candidates.forEach(c => {
                    const opt = document.createElement('option');
                    opt.value = c.id;
                    opt.textContent = `No. ${c.number} — ${c.name}` + (c.category_name ? ` (${c.category_name})` : '');
                    teamSelect.appendChild(opt);
                });
                if (batchDesc) {
                    batchDesc.textContent = `Unduh otomatis ${ev.candidates.length} poster/QR tim sekaligus dengan template & posisi ini.`;
                }
            } else {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '— Belum ada tim pada event ini —';
                teamSelect.appendChild(opt);
                if (batchDesc) {
                    batchDesc.textContent = 'Belum ada tim pada event ini.';
                }
            }
        }

        if (catSelect) {
            catSelect.innerHTML = '';
            const allOpt = document.createElement('option');
            allOpt.value = '';
            allOpt.textContent = 'Semua Kategori (Hasil Keseluruhan)';
            catSelect.appendChild(allOpt);

            if (ev && ev.categories.length > 0) {
                ev.categories.forEach(cat => {
                    const opt = document.createElement('option');
                    opt.value = cat.slug;
                    opt.textContent = `Kategori: ${cat.name}`;
                    catSelect.appendChild(opt);
                });
            }
        }

        applySelectionToUrl();
    }

    function stepTeam(delta) {
        const select = document.getElementById('qr-team-select');
        if (!select || select.options.length <= 1) return;
        let next = select.selectedIndex + delta;
        if (next < 0) next = select.options.length - 1;
        if (next >= select.options.length) next = 0;
        select.selectedIndex = next;
        applySelectionToUrl();
    }

    function applySelectionToUrl() {
        const ev = getSelectedEvent();
        if (!ev) return;

        const urlInput = document.getElementById('qr-target-url');
        const titleInput = document.getElementById('qr-label-title');
        const subInput = document.getElementById('qr-label-sub');

        if (currentQrMode === 'event') {
            urlInput.value = ev.vote_url;
            titleInput.value = 'VOTING TIM FAVORIT';
            subInput.value = 'SCAN QR CODE UNTUK VOTE TIM TERFAVORIT ANDA!';
        } else if (currentQrMode === 'team') {
            const team = getSelectedTeam();
            if (team) {
                urlInput.value = team.vote_url;
                titleInput.value = `NO. ${team.number} — ${team.name.toUpperCase()}`;
                subInput.value = team.category_name
                    ? `SCAN QR UNTUK VOTE (${team.category_name.toUpperCase()})`
                    : 'SCAN QR CODE UNTUK VOTE TIM INI!';
            } else {
                urlInput.value = ev.vote_url;
                titleInput.value = 'VOTING TIM FAVORIT';
                subInput.value = 'SCAN QR CODE UNTUK VOTE!';
            }
        } else if (currentQrMode === 'results') {
            const catSlug = document.getElementById('qr-category-select')?.value || '';
            const cat = ev.categories.find(c => c.slug === catSlug);
            if (cat) {
                urlInput.value = cat.results_url;
                titleInput.value = `HASIL LIVE — ${cat.name.toUpperCase()}`;
                subInput.value = 'SCAN QR UNTUK PANTAU KLASEMEN REAL-TIME!';
            } else {
                urlInput.value = ev.results_url;
                titleInput.value = 'HASIL VOTING LIVE';
                subInput.value = 'SCAN QR UNTUK PANTAU KLASEMEN REAL-TIME!';
            }
        }

        renderBrandedQr();
    }

    function fillCustomUrl(url, label) {
        document.getElementById('qr-target-url').value = url;
        document.getElementById('qr-label-title').value = label.toUpperCase();
        document.getElementById('qr-label-sub').value = 'SCAN QR CODE UNTUK MEMBUKA HALAMAN!';
        renderBrandedQr();
    }

    function handleTemplateUpload(e) {
        const file = e.target.files?.[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (evt) => {
            const img = new Image();
            img.onload = () => {
                templateImg = img;
                templateLoaded = true;
                document.getElementById('template-file-label').textContent = `${file.name} (${img.naturalWidth}×${img.naturalHeight}px)`;
                document.getElementById('btn-remove-template').classList.remove('hidden');
                document.getElementById('template-position-controls').classList.remove('hidden');
                document.getElementById('btn-download-single-label').textContent = 'Unduh Poster PNG HD';
                document.getElementById('branded-qr-canvas').style.cursor = 'grab';
                renderBrandedQr();
            };
            img.src = evt.target.result;
        };
        reader.readAsDataURL(file);
    }

    function clearTemplateImage() {
        templateImg = null;
        templateLoaded = false;
        lastCardBox = null;
        document.getElementById('qr-template-file').value = '';
        document.getElementById('template-file-label').textContent = 'Unggah Foto Template Poster Event (JPG / PNG)';
        document.getElementById('btn-remove-template').classList.add('hidden');
        document.getElementById('template-position-controls').classList.add('hidden');
        document.getElementById('btn-download-single-label').textContent = 'Unduh PNG HD';
        document.getElementById('branded-qr-canvas').style.cursor = 'default';
        renderBrandedQr();
    }

    function onSliderChange() {
        document.getElementById('val-pos-x').textContent = document.getElementById('qr-pos-x').value + '%';
        document.getElementById('val-pos-y').textContent = document.getElementById('qr-pos-y').value + '%';
        document.getElementById('val-qr-scale').textContent = document.getElementById('qr-scale').value + '%';
        renderBrandedQr();
    }

    function setQrColor(hex) {
        currentQrColor = hex;
        document.querySelectorAll('.qr-color-btn').forEach(btn => {
            const isSelected = btn.getAttribute('data-qr-color') === hex;
            btn.classList.toggle('ring-2', isSelected);
            btn.classList.toggle('ring-offset-2', isSelected);
            btn.classList.toggle('ring-gold-500', isSelected);
        });
        renderBrandedQr();
    }

    function scheduleRenderQr() {
        clearTimeout(renderTimer);
        renderTimer = setTimeout(renderBrandedQr, 150);
    }

    function drawRoundedRect(ctx, x, y, w, h, r) {
        const radius = Math.min(r, w / 2, h / 2);
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.arcTo(x + w, y, x + w, y + h, radius);
        ctx.arcTo(x + w, y + h, x, y + h, radius);
        ctx.arcTo(x, y + h, x, y, radius);
        ctx.arcTo(x, y, x + w, y, radius);
        ctx.closePath();
    }

    function wrapTextLines(ctx, text, maxWidth, maxLines = 3) {
        const words = text.split(/\s+/).filter(Boolean);
        const lines = [];
        let current = '';
        for (const word of words) {
            const test = current ? current + ' ' + word : word;
            if (ctx.measureText(test).width <= maxWidth) {
                current = test;
            } else {
                if (current) lines.push(current);
                current = word;
                if (lines.length === maxLines - 1) break;
            }
        }
        if (current && lines.length < maxLines) lines.push(current);
        return lines;
    }

    /**
     * Build the standalone QR card (with eVoters center logo + styled horizontal/vertical/plain layout)
     * using spec-compliant ISO/IEC 18004 QRCode.toCanvas so every phone scans it reliably.
     */
    async function buildQrCardCanvas(url, titleText, subText) {
        const showLogo = document.getElementById('qr-show-logo')?.checked ?? true;
        const qrSize = 560;
        const srcQr = document.createElement('canvas');

        if (typeof window.renderEvotersQrToCanvas !== 'function') {
            return null;
        }

        try {
            await window.renderEvotersQrToCanvas(srcQr, url, {
                width: qrSize,
                margin: 2,
                errorCorrectionLevel: 'H',
                color: {
                    dark: currentQrColor,
                    light: '#ffffff',
                },
            });
        } catch (err) {
            console.error('QR generation error:', err);
            return null;
        }

        const cardCanvas = document.createElement('canvas');
        const ctx = cardCanvas.getContext('2d');

        const drawQrWithLogo = (qx, qy, qSize) => {
            ctx.imageSmoothingEnabled = false;
            ctx.drawImage(srcQr, qx, qy, qSize, qSize);
            ctx.imageSmoothingEnabled = true;

            if (showLogo && logoLoaded) {
                // Keep badge strictly <= 18% of QR width with no shadow bleed so Level-H scans instantly
                const badge = Math.round(qSize * 0.18);
                const bx = qx + (qSize - badge) / 2;
                const by = qy + (qSize - badge) / 2;
                const br = Math.round(badge * 0.2);

                ctx.fillStyle = '#ffffff';
                drawRoundedRect(ctx, bx, by, badge, badge, br);
                ctx.fill();

                ctx.strokeStyle = '#ffffff';
                ctx.lineWidth = 6;
                drawRoundedRect(ctx, bx, by, badge, badge, br);
                ctx.stroke();

                const padIn = Math.round(badge * 0.12);
                const maxW = badge - padIn * 2;
                const maxH = badge - padIn * 2;
                const ratio = Math.min(maxW / logoImg.naturalWidth, maxH / logoImg.naturalHeight);
                const dw = logoImg.naturalWidth * ratio;
                const dh = logoImg.naturalHeight * ratio;
                ctx.drawImage(logoImg, bx + (badge - dw) / 2, by + (badge - dh) / 2, dw, dh);
            }
        };

        if (currentCardStyle === 'qr_only') {
            const pad = 44;
            cardCanvas.width = qrSize + pad * 2;
            cardCanvas.height = qrSize + pad * 2;

            ctx.fillStyle = '#ffffff';
            drawRoundedRect(ctx, 0, 0, cardCanvas.width, cardCanvas.height, 42);
            ctx.fill();

            drawQrWithLogo(pad, pad, qrSize);
            return cardCanvas;
        }

        if (currentCardStyle === 'horizontal') {
            // Poster Style: White rounded card with QR on left + Title & Gold CTA Pill on right
            const pad = 44;
            const gap = 36;
            const textColW = 470;
            cardCanvas.width = pad + qrSize + gap + textColW + pad;
            cardCanvas.height = pad + qrSize + pad;

            ctx.fillStyle = '#ffffff';
            drawRoundedRect(ctx, 0, 0, cardCanvas.width, cardCanvas.height, 56);
            ctx.fill();

            drawQrWithLogo(pad, pad, qrSize);

            // Right text column
            const txCenter = pad + qrSize + gap + textColW / 2;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            // Title (bold navy, wrapped up to 3 lines)
            ctx.fillStyle = '#142654';
            ctx.font = '900 44px "Plus Jakarta Sans", system-ui, sans-serif';
            const titleLines = wrapTextLines(ctx, titleText || 'VOTING TIM FAVORIT', textColW - 16, 3);
            const titleLineH = 54;
            const titleBlockH = titleLines.length * titleLineH;

            // Yellow/Gold CTA pill
            const pillH = subText ? 156 : 0;
            const totalContentH = titleBlockH + (pillH ? 26 + pillH : 0);
            let curY = (cardCanvas.height - totalContentH) / 2 + titleLineH / 2;

            titleLines.forEach(line => {
                ctx.fillText(line, txCenter, curY);
                curY += titleLineH;
            });

            if (subText) {
                const pillY = curY - titleLineH / 2 + 26;
                const pillX = pad + qrSize + gap + 6;
                const pillW = textColW - 12;

                ctx.fillStyle = '#facc15';
                drawRoundedRect(ctx, pillX, pillY, pillW, pillH, 28);
                ctx.fill();

                ctx.fillStyle = '#142654';
                ctx.font = '800 28px "Plus Jakarta Sans", system-ui, sans-serif';
                const subLines = wrapTextLines(ctx, subText, pillW - 36, 3);
                const subLineH = 38;
                const subStartY = pillY + (pillH - subLines.length * subLineH) / 2 + subLineH / 2;
                subLines.forEach((line, idx) => {
                    ctx.fillText(line, txCenter, subStartY + idx * subLineH);
                });
            }

            return cardCanvas;
        }

        // Vertical Card Style: QR on top + Title & Gold CTA Pill underneath
        const pad = 52;
        const footerH = 220;
        cardCanvas.width = qrSize + pad * 2;
        cardCanvas.height = qrSize + pad * 2 + footerH;

        ctx.fillStyle = '#ffffff';
        drawRoundedRect(ctx, 0, 0, cardCanvas.width, cardCanvas.height, 48);
        ctx.fill();

        drawQrWithLogo(pad, pad, qrSize);

        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        const centerX = cardCanvas.width / 2;
        ctx.fillStyle = '#142654';
        ctx.font = '900 36px "Plus Jakarta Sans", system-ui, sans-serif';
        const vTitleLines = wrapTextLines(ctx, titleText || 'VOTING TIM FAVORIT', qrSize, 2);
        const startTitleY = pad + qrSize + 44;
        vTitleLines.forEach((line, i) => {
            ctx.fillText(line, centerX, startTitleY + i * 44);
        });

        if (subText) {
            const pillW = qrSize;
            const pillH = 74;
            const pillX = pad;
            const pillY = cardCanvas.height - pad - pillH + 10;

            ctx.fillStyle = '#facc15';
            drawRoundedRect(ctx, pillX, pillY, pillW, pillH, 20);
            ctx.fill();

            ctx.fillStyle = '#142654';
            ctx.font = '800 22px "Plus Jakarta Sans", system-ui, sans-serif';
            const subLines = wrapTextLines(ctx, subText, pillW - 28, 2);
            const subLineH = 28;
            const subStartY = pillY + (pillH - subLines.length * subLineH) / 2 + subLineH / 2;
            subLines.forEach((line, idx) => {
                ctx.fillText(line, centerX, subStartY + idx * subLineH);
            });
        }

        return cardCanvas;
    }

    async function renderToCanvas(outCanvas, url, titleText, subText) {
        const cardCanvas = await buildQrCardCanvas(url, titleText, subText);
        if (!cardCanvas) return;

        const ctx = outCanvas.getContext('2d');

        if (templateLoaded && templateImg) {
            // Render at full original poster resolution!
            const pw = templateImg.naturalWidth;
            const ph = templateImg.naturalHeight;
            outCanvas.width = pw;
            outCanvas.height = ph;

            ctx.drawImage(templateImg, 0, 0, pw, ph);

            const posXRatio = parseFloat(document.getElementById('qr-pos-x')?.value || '57') / 100;
            const posYRatio = parseFloat(document.getElementById('qr-pos-y')?.value || '70') / 100;
            const scaleRatio = parseFloat(document.getElementById('qr-scale')?.value || '40') / 100;

            const drawW = pw * scaleRatio;
            const drawH = drawW * (cardCanvas.height / cardCanvas.width);
            const dx = Math.max(0, Math.min(pw - drawW, pw * posXRatio));
            const dy = Math.max(0, Math.min(ph - drawH, ph * posYRatio));

            ctx.save();
            ctx.shadowColor = 'rgba(15, 23, 42, 0.28)';
            ctx.shadowBlur = Math.max(18, pw * 0.025);
            ctx.shadowOffsetY = Math.max(6, pw * 0.008);
            ctx.drawImage(cardCanvas, dx, dy, drawW, drawH);
            ctx.restore();

            lastCardBox = { x: dx, y: dy, w: drawW, h: drawH };
        } else {
            // Standalone QR Card Mode
            outCanvas.width = cardCanvas.width;
            outCanvas.height = cardCanvas.height;
            ctx.drawImage(cardCanvas, 0, 0);
            lastCardBox = null;
        }
    }

    async function renderBrandedQr() {
        const url = (document.getElementById('qr-target-url')?.value || '').trim() || '{{ route("home") }}';
        const openBtn = document.getElementById('qr-open-url-btn');
        if (openBtn) openBtn.href = url;

        const titleText = (document.getElementById('qr-label-title')?.value || '').trim();
        const subText = (document.getElementById('qr-label-sub')?.value || '').trim();
        const outCanvas = document.getElementById('branded-qr-canvas');

        await renderToCanvas(outCanvas, url, titleText, subText);
    }

    function downloadBrandedQr() {
        const canvas = document.getElementById('branded-qr-canvas');
        if (!canvas) return;
        const title = (document.getElementById('qr-label-title')?.value || 'eVoters').trim();
        const safe = title.replace(/[^a-zA-Z0-9_-]+/g, '-').replace(/^-|-$/g, '').slice(0, 55) || 'eVoters';
        const prefix = templateLoaded ? 'Poster-QR-' : 'QR-eVoters-';

        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = `${prefix}${safe}.png`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    async function downloadAllTeamsBatch() {
        const ev = getSelectedEvent();
        if (!ev || !ev.candidates || ev.candidates.length === 0) {
            if (window.showAppToast) window.showAppToast('Belum ada tim pada event ini.', 'error');
            return;
        }

        const btn = document.getElementById('btn-batch-download');
        const progBox = document.getElementById('batch-progress-bar');
        const progText = document.getElementById('batch-progress-text');
        const progPct = document.getElementById('batch-progress-pct');
        const progFill = document.getElementById('batch-progress-fill');

        btn.disabled = true;
        btn.classList.add('opacity-60');
        progBox.classList.remove('hidden');

        const tempCanvas = document.createElement('canvas');
        const total = ev.candidates.length;
        const prefix = templateLoaded ? 'Poster-QR-' : 'QR-';

        for (let i = 0; i < total; i++) {
            const team = ev.candidates[i];
            const pct = Math.round(((i + 1) / total) * 100);
            progText.textContent = `Mengunduh (${i + 1}/${total}): ${team.name}`;
            progPct.textContent = `${pct}%`;
            progFill.style.width = `${pct}%`;

            const title = `NO. ${team.number} — ${team.name.toUpperCase()}`;
            const sub = team.category_name
                ? `SCAN QR UNTUK VOTE (${team.category_name.toUpperCase()})`
                : 'SCAN QR CODE UNTUK VOTE TIM INI!';

            await renderToCanvas(tempCanvas, team.vote_url, title, sub);

            const safeName = team.name.replace(/[^a-zA-Z0-9_-]+/g, '-').replace(/^-|-$/g, '');
            const link = document.createElement('a');
            link.href = tempCanvas.toDataURL('image/png');
            link.download = `${prefix}No${team.number}-${safeName}.png`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            // Small delay so browser doesn't drop consecutive downloads
            await new Promise(r => setTimeout(r, 320));
        }

        btn.disabled = false;
        btn.classList.remove('opacity-60');
        progText.textContent = `Selesai! ${total} file berhasil diunduh.`;
        if (window.showAppToast) {
            window.showAppToast(`Berhasil mengunduh ${total} desain QR tim!`, 'success');
        }
    }

    function copyQrUrl() {
        const url = document.getElementById('qr-target-url')?.value || '';
        if (!url) return;
        navigator.clipboard.writeText(url).then(() => {
            if (window.showAppToast) {
                window.showAppToast('Tautan tujuan berhasil disalin!', 'success');
            }
        });
    }

    // Drag-to-reposition QR card directly on the poster canvas!
    (function setupCanvasDrag() {
        const canvas = document.getElementById('branded-qr-canvas');
        if (!canvas) return;

        function getCanvasCoords(evt) {
            const rect = canvas.getBoundingClientRect();
            const clientX = evt.touches ? evt.touches[0].clientX : evt.clientX;
            const clientY = evt.touches ? evt.touches[0].clientY : evt.clientY;
            return {
                x: (clientX - rect.left) * (canvas.width / rect.width),
                y: (clientY - rect.top) * (canvas.height / rect.height),
            };
        }

        function onDown(evt) {
            if (!templateLoaded || !lastCardBox) return;
            const pt = getCanvasCoords(evt);
            if (
                pt.x >= lastCardBox.x && pt.x <= lastCardBox.x + lastCardBox.w &&
                pt.y >= lastCardBox.y && pt.y <= lastCardBox.y + lastCardBox.h
            ) {
                isDraggingCard = true;
                dragOffsetX = pt.x - lastCardBox.x;
                dragOffsetY = pt.y - lastCardBox.y;
                canvas.style.cursor = 'grabbing';
                evt.preventDefault();
            }
        }

        function onMove(evt) {
            if (!isDraggingCard || !templateLoaded) return;
            evt.preventDefault();
            const pt = getCanvasCoords(evt);
            const newX = Math.max(0, Math.min(canvas.width, pt.x - dragOffsetX));
            const newY = Math.max(0, Math.min(canvas.height, pt.y - dragOffsetY));
            const pctX = Math.max(2, Math.min(90, Math.round((newX / canvas.width) * 100)));
            const pctY = Math.max(2, Math.min(90, Math.round((newY / canvas.height) * 100)));

            document.getElementById('qr-pos-x').value = pctX;
            document.getElementById('qr-pos-y').value = pctY;
            document.getElementById('val-pos-x').textContent = pctX + '%';
            document.getElementById('val-pos-y').textContent = pctY + '%';
            renderBrandedQr();
        }

        function onUp() {
            if (!isDraggingCard) return;
            isDraggingCard = false;
            canvas.style.cursor = templateLoaded ? 'grab' : 'default';
        }

        canvas.addEventListener('mousedown', onDown);
        window.addEventListener('mousemove', onMove);
        window.addEventListener('mouseup', onUp);

        canvas.addEventListener('touchstart', onDown, { passive: false });
        window.addEventListener('touchmove', onMove, { passive: false });
        window.addEventListener('touchend', onUp);
    })();

    document.addEventListener('DOMContentLoaded', () => {
        onEventChange();
        renderBrandedQr();
    });
    window.addEventListener('evoters-qr-ready', () => {
        renderBrandedQr();
    });
</script>
@endsection
