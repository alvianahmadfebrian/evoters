@extends('layouts.cms')

@section('title', 'Generator QR Code — eVoters CMS')
@section('page_title', 'Generator QR Code eVoters')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header Strip -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold text-slate-950">Buat QR Code Berlogo eVoters</h2>
            <p class="text-xs text-slate-500 mt-0.5">Arahkan ke halaman event, tim peserta, grafik hasil, atau tautan kustom dengan logo eVoters di tengahnya.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        <!-- LEFT CONTROLS (7 cols) -->
        <div class="lg:col-span-7 space-y-6">
            <div class="surface-card rounded-3xl p-6 sm:p-7 space-y-6">

                <!-- Mode Selector -->
                <div class="space-y-2.5">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">1. Pilih Halaman Tujuan</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <button type="button" data-qr-mode="event" onclick="setQrMode('event')" class="qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-slate-900 text-white border-slate-900">
                            <i class="fa-solid fa-calendar-check mr-1"></i> Event
                        </button>
                        <button type="button" data-qr-mode="team" onclick="setQrMode('team')" class="qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400">
                            <i class="fa-solid fa-users mr-1"></i> Per Tim
                        </button>
                        <button type="button" data-qr-mode="results" onclick="setQrMode('results')" class="qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400">
                            <i class="fa-solid fa-chart-simple mr-1"></i> Hasil
                        </button>
                        <button type="button" data-qr-mode="custom" onclick="setQrMode('custom')" class="qr-mode-btn px-3 py-2.5 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-white text-slate-700 border-slate-200 hover:border-slate-400">
                            <i class="fa-solid fa-link mr-1"></i> Custom
                        </button>
                    </div>
                </div>

                <!-- Dynamic Picker: Event / Team / Results -->
                <div id="picker-event-wrap" class="space-y-4">
                    <div class="space-y-1.5">
                        <label for="qr-event-select" class="block text-xs font-bold text-slate-700">Pilih Event</label>
                        <select id="qr-event-select" onchange="onEventChange()" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold">
                            @forelse($events as $ev)
                                <option value="{{ $ev->id }}">{{ $ev->title }}</option>
                            @empty
                                <option value="">— Belum ada event —</option>
                            @endforelse
                        </select>
                    </div>

                    <!-- Team Picker (shown in 'team' mode) -->
                    <div id="picker-team-wrap" class="hidden space-y-1.5">
                        <label for="qr-team-select" class="block text-xs font-bold text-slate-700">Pilih Tim / Sekolah</label>
                        <select id="qr-team-select" onchange="applySelectionToUrl()" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold"></select>
                    </div>

                    <!-- Category Picker (shown in 'results' mode) -->
                    <div id="picker-category-wrap" class="hidden space-y-1.5">
                        <label for="qr-category-select" class="block text-xs font-bold text-slate-700">Pilih Kategori Grafik (Opsional)</label>
                        <select id="qr-category-select" onchange="applySelectionToUrl()" class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold"></select>
                    </div>
                </div>

                <!-- Static Quick Links (shown in 'custom' mode) -->
                <div id="picker-custom-wrap" class="hidden space-y-2">
                    <span class="block text-xs font-bold text-slate-700">Pintasan Halaman Situs</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach($staticPages as $sp)
                            <button
                                type="button"
                                onclick="fillCustomUrl(@json($sp['url']), @json($sp['label']))"
                                class="px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-gold-50 border border-slate-200 hover:border-gold-300 text-xs font-semibold text-slate-700 hover:text-gold-800 transition-colors cursor-pointer"
                            >
                                {{ $sp['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Target URL Input -->
                <div class="space-y-1.5 pt-2 border-t border-slate-100">
                    <label for="qr-target-url" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">2. Tautan (URL) Tujuan</label>
                    <div class="flex items-center gap-2">
                        <input
                            type="url"
                            id="qr-target-url"
                            value="{{ $events->first() ? route('event.show', $events->first()->slug) : route('home') }}"
                            oninput="scheduleRenderQr()"
                            placeholder="https://e-voters.id/..."
                            class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs font-mono text-slate-800"
                        >
                        <a
                            id="qr-open-url-btn"
                            href="{{ $events->first() ? route('event.show', $events->first()->slug) : route('home') }}"
                            target="_blank"
                            title="Buka Tautan"
                            class="btn-soft px-3.5 py-2.5 rounded-xl text-xs font-bold flex-shrink-0 inline-flex items-center justify-center"
                        >
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>
                </div>

                <!-- Customization Controls -->
                <div class="space-y-4 pt-2 border-t border-slate-100">
                    <span class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">3. Tampilan &amp; Label QR</span>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="qr-label-title" class="block text-xs font-bold text-slate-700">Judul di Bawah QR (Opsional)</label>
                            <input
                                type="text"
                                id="qr-label-title"
                                value="{{ $events->first() ? $events->first()->title : 'SCAN UNTUK VOTING' }}"
                                oninput="scheduleRenderQr()"
                                placeholder="Contoh: NO. 01 — SDN CIGOMBONG 02"
                                class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs font-semibold"
                            >
                        </div>
                        <div class="space-y-1.5">
                            <label for="qr-label-sub" class="block text-xs font-bold text-slate-700">Sub-judul (Opsional)</label>
                            <input
                                type="text"
                                id="qr-label-sub"
                                value="Scan QR untuk membuka halaman di eVoters.id"
                                oninput="scheduleRenderQr()"
                                placeholder="Contoh: Kategori SD • e-voters.id"
                                class="input-modern w-full px-3.5 py-2.5 rounded-xl text-xs"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                        <!-- Color Presets -->
                        <div class="space-y-1.5">
                            <span class="block text-xs font-bold text-slate-700">Warna QR Code</span>
                            <div class="flex items-center gap-2">
                                <button type="button" data-qr-color="#0f172a" onclick="setQrColor('#0f172a')" title="Navy eVoters" class="qr-color-btn w-8 h-8 rounded-lg bg-[#0f172a] ring-2 ring-offset-2 ring-gold-500 cursor-pointer"></button>
                                <button type="button" data-qr-color="#000000" onclick="setQrColor('#000000')" title="Hitam Klasik" class="qr-color-btn w-8 h-8 rounded-lg bg-black border border-slate-200 cursor-pointer"></button>
                                <button type="button" data-qr-color="#162750" onclick="setQrColor('#162750')" title="Biru Royal" class="qr-color-btn w-8 h-8 rounded-lg bg-[#162750] border border-slate-200 cursor-pointer"></button>
                                <button type="button" data-qr-color="#8a5a10" onclick="setQrColor('#8a5a10')" title="Emas Gelap" class="qr-color-btn w-8 h-8 rounded-lg bg-[#8a5a10] border border-slate-200 cursor-pointer"></button>
                            </div>
                        </div>

                        <!-- Toggles -->
                        <div class="space-y-2">
                            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" id="qr-show-logo" checked onchange="renderBrandedQr()" class="w-4 h-4 rounded accent-[#162750]">
                                <span class="text-xs font-bold text-slate-800">Logo eVoters di tengah QR</span>
                            </label>
                            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" id="qr-show-frame" checked onchange="renderBrandedQr()" class="w-4 h-4 rounded accent-[#162750]">
                                <span class="text-xs font-bold text-slate-800">Sertakan kartu label teks</span>
                            </label>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- RIGHT LIVE PREVIEW (5 cols) -->
        <div class="lg:col-span-5 lg:sticky lg:top-24">
            <div class="surface-card rounded-3xl p-6 sm:p-7 space-y-5 text-center">
                <div class="flex items-center justify-between text-left">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-gold-700 block">Pratinjau Real-Time</span>
                        <h3 class="text-sm font-extrabold text-slate-950">Siap Cetak &amp; Scan (PNG HD)</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold">
                        Level H (30%)
                    </span>
                </div>

                <!-- Rendered Branded Canvas -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-center">
                    <canvas id="branded-qr-canvas" class="max-w-full h-auto rounded-xl shadow-sm bg-white" style="max-height: 360px;"></canvas>
                </div>

                <!-- Hidden workspace for qrcodejs -->
                <div id="qr-hidden-work" class="hidden"></div>

                <!-- Actions -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <button type="button" onclick="downloadBrandedQr()" class="btn-gold py-3 px-4 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-download"></i>
                        <span>Unduh PNG HD</span>
                    </button>
                    <button type="button" onclick="copyQrUrl()" class="btn-soft py-3 px-4 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-regular fa-copy text-gold-600"></i>
                        <span>Salin Tautan</span>
                    </button>
                </div>

                <p class="text-[11px] text-slate-400 leading-relaxed">
                    Menggunakan koreksi error <strong>Level H</strong> agar logo eVoters di tengah tetap cepat &amp; akurat terbaca oleh semua kamera HP.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const qrEventsData = @json($eventsPayload);
    const evotersLogoSrc = @json(asset('images/logo2.png'));

    let currentQrMode = 'event';
    let currentQrColor = '#0f172a';
    let renderTimer = null;
    let logoImg = new Image();
    let logoLoaded = false;

    logoImg.crossOrigin = 'anonymous';
    logoImg.onload = () => {
        logoLoaded = true;
        renderBrandedQr();
    };
    logoImg.src = evotersLogoSrc;

    function getSelectedEvent() {
        const id = parseInt(document.getElementById('qr-event-select')?.value || '0', 10);
        return qrEventsData.find(e => e.id === id) || null;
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

        if (mode === 'custom') {
            eventWrap.classList.add('hidden');
            customWrap.classList.remove('hidden');
        } else {
            eventWrap.classList.remove('hidden');
            customWrap.classList.add('hidden');
            teamWrap.classList.toggle('hidden', mode !== 'team');
            catWrap.classList.toggle('hidden', mode !== 'results');
            onEventChange();
        }
    }

    function onEventChange() {
        const ev = getSelectedEvent();
        const teamSelect = document.getElementById('qr-team-select');
        const catSelect = document.getElementById('qr-category-select');

        if (teamSelect) {
            teamSelect.innerHTML = '';
            if (ev && ev.candidates.length > 0) {
                ev.candidates.forEach(c => {
                    const opt = document.createElement('option');
                    opt.value = c.id;
                    opt.textContent = `No. ${c.number} — ${c.name}` + (c.category_name ? ` (${c.category_name})` : '');
                    teamSelect.appendChild(opt);
                });
            } else {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '— Belum ada tim pada event ini —';
                teamSelect.appendChild(opt);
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

    function applySelectionToUrl() {
        const ev = getSelectedEvent();
        if (!ev) return;

        const urlInput = document.getElementById('qr-target-url');
        const titleInput = document.getElementById('qr-label-title');
        const subInput = document.getElementById('qr-label-sub');

        if (currentQrMode === 'event') {
            urlInput.value = ev.vote_url;
            titleInput.value = ev.title;
            subInput.value = 'Scan QR untuk Vote di eVoters.id';
        } else if (currentQrMode === 'team') {
            const teamId = parseInt(document.getElementById('qr-team-select')?.value || '0', 10);
            const team = ev.candidates.find(c => c.id === teamId);
            if (team) {
                urlInput.value = team.vote_url;
                titleInput.value = `NO. ${team.number} — ${team.name}`;
                subInput.value = (team.category_name ? `${team.category_name} • ` : '') + ev.title;
            }
        } else if (currentQrMode === 'results') {
            const catSlug = document.getElementById('qr-category-select')?.value || '';
            const cat = ev.categories.find(c => c.slug === catSlug);
            if (cat) {
                urlInput.value = cat.results_url;
                titleInput.value = `Hasil Live — ${cat.name}`;
                subInput.value = ev.title;
            } else {
                urlInput.value = ev.results_url;
                titleInput.value = `Hasil Live — ${ev.title}`;
                subInput.value = 'Pantau klasemen real-time di eVoters.id';
            }
        }

        renderBrandedQr();
    }

    function fillCustomUrl(url, label) {
        document.getElementById('qr-target-url').value = url;
        document.getElementById('qr-label-title').value = label;
        document.getElementById('qr-label-sub').value = 'eVoters.id — Digital Voting Platform';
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
        renderTimer = setTimeout(renderBrandedQr, 180);
    }

    function drawRoundedRect(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
    }

    function renderBrandedQr() {
        const url = (document.getElementById('qr-target-url')?.value || '').trim() || '{{ route("home") }}';
        const openBtn = document.getElementById('qr-open-url-btn');
        if (openBtn) openBtn.href = url;

        const showLogo = document.getElementById('qr-show-logo')?.checked ?? true;
        const showFrame = document.getElementById('qr-show-frame')?.checked ?? true;
        const titleText = (document.getElementById('qr-label-title')?.value || '').trim();
        const subText = (document.getElementById('qr-label-sub')?.value || '').trim();

        const workEl = document.getElementById('qr-hidden-work');
        workEl.innerHTML = '';

        const qrSize = 840;
        new QRCode(workEl, {
            text: url,
            width: qrSize,
            height: qrSize,
            colorDark: currentQrColor,
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

        // qrcodejs draws synchronously on canvas
        const sourceCanvas = workEl.querySelector('canvas');
        if (!sourceCanvas) return;

        const pad = 72;
        const hasFooterText = showFrame && (titleText !== '' || subText !== '');
        const footerHeight = hasFooterText ? 180 : 0;
        const canvasW = qrSize + pad * 2;
        const canvasH = qrSize + pad * 2 + footerHeight;

        const outCanvas = document.getElementById('branded-qr-canvas');
        outCanvas.width = canvasW;
        outCanvas.height = canvasH;
        const ctx = outCanvas.getContext('2d');

        // Clean white background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvasW, canvasH);

        // Subtle outer border when frame enabled
        if (showFrame) {
            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 4;
            drawRoundedRect(ctx, 12, 12, canvasW - 24, canvasH - 24, 36);
            ctx.stroke();
        }

        // Draw QR code crisp
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(sourceCanvas, pad, pad, qrSize, qrSize);
        ctx.imageSmoothingEnabled = true;

        // Draw centered eVoters logo badge
        if (showLogo && logoLoaded) {
            const badgeSize = Math.round(qrSize * 0.23);
            const bx = pad + (qrSize - badgeSize) / 2;
            const by = pad + (qrSize - badgeSize) / 2;

            // White rounded background with subtle gold/slate border
            ctx.save();
            ctx.shadowColor = 'rgba(15, 23, 42, 0.14)';
            ctx.shadowBlur = 18;
            ctx.shadowOffsetY = 4;
            ctx.fillStyle = '#ffffff';
            drawRoundedRect(ctx, bx, by, badgeSize, badgeSize, 28);
            ctx.fill();
            ctx.restore();

            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 4;
            drawRoundedRect(ctx, bx, by, badgeSize, badgeSize, 28);
            ctx.stroke();

            // Fit logo cleanly inside badge preserving aspect ratio
            const innerPad = 18;
            const maxW = badgeSize - innerPad * 2;
            const maxH = badgeSize - innerPad * 2;
            const ratio = Math.min(maxW / logoImg.naturalWidth, maxH / logoImg.naturalHeight);
            const drawW = logoImg.naturalWidth * ratio;
            const drawH = logoImg.naturalHeight * ratio;
            const lx = bx + (badgeSize - drawW) / 2;
            const ly = by + (badgeSize - drawH) / 2;
            ctx.drawImage(logoImg, lx, ly, drawW, drawH);
        }

        // Draw footer label text
        if (hasFooterText) {
            const dividerY = pad + qrSize + 28;
            ctx.strokeStyle = '#f1f5f9';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(pad, dividerY);
            ctx.lineTo(canvasW - pad, dividerY);
            ctx.stroke();

            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            if (titleText) {
                ctx.fillStyle = '#0f172a';
                ctx.font = '800 36px "Plus Jakarta Sans", system-ui, sans-serif';
                let displayTitle = titleText;
                while (ctx.measureText(displayTitle).width > canvasW - pad * 2 && displayTitle.length > 10) {
                    displayTitle = displayTitle.slice(0, -2) + '…';
                }
                ctx.fillText(displayTitle, canvasW / 2, dividerY + 62);
            }

            if (subText) {
                ctx.fillStyle = '#64748b';
                ctx.font = '600 25px "Plus Jakarta Sans", system-ui, sans-serif';
                let displaySub = subText;
                while (ctx.measureText(displaySub).width > canvasW - pad * 2 && displaySub.length > 10) {
                    displaySub = displaySub.slice(0, -2) + '…';
                }
                ctx.fillText(displaySub, canvasW / 2, dividerY + (titleText ? 114 : 76));
            }
        }
    }

    function downloadBrandedQr() {
        const canvas = document.getElementById('branded-qr-canvas');
        if (!canvas) return;
        const title = (document.getElementById('qr-label-title')?.value || 'eVoters').trim();
        const safe = title.replace(/[^a-zA-Z0-9_-]+/g, '-').replace(/^-|-$/g, '').slice(0, 50) || 'eVoters';

        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = `QR-eVoters-${safe}.png`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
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

    document.addEventListener('DOMContentLoaded', () => {
        onEventChange();
        renderBrandedQr();
    });
</script>
@endsection
