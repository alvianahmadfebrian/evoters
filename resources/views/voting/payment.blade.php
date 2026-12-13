@extends('layouts.app')

@section('title', 'Pembayaran QRIS Resmi — e-Voters.id')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-xl mx-auto py-4 sm:py-8">

    <!-- 3-Step Checkout Progress -->
    <div class="flex items-center justify-between max-w-sm mx-auto mb-8 px-2">
        <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full bg-emerald-600 text-white text-xs font-extrabold flex items-center justify-center shadow-xs">
                <i class="fa-solid fa-check"></i>
            </div>
            <span class="text-[10px] font-bold text-slate-500 mt-1.5">Event</span>
        </div>
        <div class="h-0.5 flex-grow mx-2 -mt-4 bg-emerald-500 rounded-full"></div>
        <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full bg-emerald-600 text-white text-xs font-extrabold flex items-center justify-center shadow-xs">
                <i class="fa-solid fa-check"></i>
            </div>
            <span class="text-[10px] font-bold text-slate-500 mt-1.5">Kandidat</span>
        </div>
        <div class="h-0.5 flex-grow mx-2 -mt-4 bg-gradient-to-r from-emerald-500 to-gold-500 rounded-full"></div>
        <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-gold-600 to-gold-500 text-white text-xs font-extrabold flex items-center justify-center shadow-md ring-4 ring-gold-500/15">
                3
            </div>
            <span class="text-[10px] font-extrabold text-gold-800 mt-1.5">Bayar QRIS</span>
        </div>
    </div>

    <!-- Main Fintech Invoice Card -->
    <div class="surface-card rounded-[2rem] p-6 sm:p-8 space-y-6 relative overflow-hidden">
        <!-- Header Status -->
        <div class="text-center space-y-2">
            <div id="payment-status-badge" class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200/80">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                <span>Menunggu Pembayaran</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-950 tracking-tight">Selesaikan Pembayaran QRIS</h1>
            <p class="text-xs text-slate-500 max-w-sm mx-auto leading-relaxed">
                Scan kode QR di bawah menggunakan aplikasi Mobile Banking atau E-Wallet Anda. Suara otomatis masuk begitu pembayaran berhasil.
            </p>
        </div>

        <!-- Candidate Order Summary -->
        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-12 h-12 rounded-xl overflow-hidden bg-white border border-slate-200 flex-shrink-0 flex items-center justify-center">
                    @if($candidate->photo)
                        <img src="{{ asset($candidate->photo) }}" alt="{{ $candidate->name }}" class="w-full h-full object-cover">
                    @elseif($event->banner_image)
                        <img src="{{ asset($event->banner_image) }}" alt="{{ $candidate->name }}" class="w-full h-full object-contain p-1">
                    @else
                        @php $theme = $candidate->card_theme; @endphp
                        <div class="w-full h-full flex items-center justify-center text-center px-1" style="background: linear-gradient(135deg, {{ $theme['from'] }}, {{ $theme['to'] }});">
                            <span class="text-[8px] font-extrabold text-white leading-tight line-clamp-2">{{ $candidate->name }}</span>
                        </div>
                    @endif
                </div>
                <div class="min-w-0">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-gold-700 block">
                        No. {{ sprintf('%02d', $candidate->candidate_number) }}
                    </span>
                    <h4 class="font-extrabold text-slate-900 text-sm truncate">{{ $candidate->name }}</h4>
                    <p class="text-[11px] text-slate-500 truncate">{{ $event->title }}</p>
                </div>
            </div>
            <div class="text-right flex-shrink-0">
                <span class="px-2.5 py-0.5 rounded-lg bg-white border border-slate-200 text-slate-800 text-[11px] font-extrabold font-mono">
                    {{ $vote->quantity }}x Suara
                </span>
                <div class="text-sm font-extrabold text-gold-700 font-mono mt-1">
                    Rp {{ number_format($vote->amount, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Official QRIS Frame -->
        <div class="rounded-3xl p-5 sm:p-6 bg-gradient-to-b from-white to-slate-50/70 border-2 border-slate-200/80 text-center space-y-4">
            <!-- QRIS Header Strip -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="text-base font-black italic tracking-tighter text-slate-900">
                        QR<span class="text-rose-600">I</span>S
                    </span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest pl-2 border-l border-slate-200">
                        Standar Pembayaran Nasional
                    </span>
                </div>
                <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 text-[9px] font-extrabold tracking-wider text-slate-700">
                    GPN
                </span>
            </div>

            <!-- Merchant Info -->
            <div>
                <h3 class="text-sm font-extrabold text-slate-950 uppercase tracking-wide">{{ config('company.brand', 'EVOTERS.ID') }}</h3>
                <p class="text-[11px] font-mono text-slate-400 mt-0.5">Ref: {{ $vote->payment_ref }}</p>
            </div>

            <!-- QR Canvas / Image -->
            <div class="inline-block mx-auto p-3.5 bg-white rounded-2xl border border-slate-200 shadow-sm relative">
                <div id="qris-wrapper" class="w-52 h-52 sm:w-60 sm:h-60 flex items-center justify-center relative overflow-hidden bg-white">
                    @php $qrImageUrl = $vote->qr_image; @endphp

                    @if($qrImageUrl && filter_var($qrImageUrl, FILTER_VALIDATE_URL))
                        <img id="qris-image" src="{{ $qrImageUrl }}" alt="QRIS Pembayaran" class="w-full h-full object-contain rounded-lg" onerror="handleQrImageError(this)">
                        <div id="qrcode-canvas" class="w-full h-full flex items-center justify-center hidden"></div>
                    @else
                        <div id="qrcode-canvas" class="w-full h-full flex items-center justify-center"></div>
                    @endif

                    <div class="absolute inset-x-0 h-0.5 bg-gradient-to-r from-transparent via-gold-500 to-transparent shadow-[0_0_8px_#ce922c] pointer-events-none animate-scan"></div>
                </div>
            </div>

            <!-- Timer & Nominal Box -->
            <div class="grid grid-cols-2 gap-3 max-w-sm mx-auto text-left pt-1">
                <div class="p-3 rounded-xl bg-white border border-slate-200/80">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Batas Waktu</span>
                    <div class="flex items-center gap-1.5 text-amber-600 font-mono font-extrabold text-sm mt-0.5">
                        <i class="fa-regular fa-clock text-xs"></i>
                        <span id="countdown">14:59</span>
                    </div>
                </div>
                <div class="p-3 rounded-xl bg-white border border-slate-200/80">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Nominal Bayar</span>
                    <div class="flex items-center justify-between mt-0.5">
                        <span class="text-slate-950 font-mono font-extrabold text-sm">Rp {{ number_format($vote->amount, 0, ',', '.') }}</span>
                        <button type="button" onclick="copyAmount('{{ $vote->amount }}')" title="Salin Nominal" class="text-slate-400 hover:text-gold-700 text-xs cursor-pointer px-1">
                            <i class="fa-regular fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-center gap-2.5 pt-1">
                <a
                    href="{{ route('vote.download.qr', $vote->id) }}"
                    id="btn-download-qr"
                    onclick="return handleDownloadClick(event)"
                    class="btn-gold flex-1 max-w-[185px] py-2.5 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5"
                >
                    <i class="fa-solid fa-download text-xs"></i>
                    <span>Unduh QRIS</span>
                </a>
                <button
                    type="button"
                    onclick="checkStatusManual()"
                    id="btn-check-status"
                    class="btn-soft flex-1 max-w-[185px] py-2.5 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer"
                >
                    <i class="fa-solid fa-arrows-rotate text-xs text-slate-500"></i>
                    <span>Cek Status</span>
                </button>
            </div>
        </div>

        <!-- Supported Channels -->
        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/60 text-center space-y-2">
            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 block">Menerima Seluruh Kanal QRIS</span>
            <div class="flex flex-wrap items-center justify-center gap-1.5 text-[11px] font-bold">
                <span class="px-2.5 py-1 bg-white rounded-lg border border-slate-200/80 text-blue-700">BCA</span>
                <span class="px-2.5 py-1 bg-white rounded-lg border border-slate-200/80 text-amber-700">Mandiri</span>
                <span class="px-2.5 py-1 bg-white rounded-lg border border-slate-200/80 text-blue-600">BRI</span>
                <span class="px-2.5 py-1 bg-white rounded-lg border border-slate-200/80 text-teal-700">BNI</span>
                <span class="px-2.5 py-1 bg-white rounded-lg border border-slate-200/80 text-emerald-600">GoPay</span>
                <span class="px-2.5 py-1 bg-white rounded-lg border border-slate-200/80 text-sky-600">DANA</span>
                <span class="px-2.5 py-1 bg-white rounded-lg border border-slate-200/80 text-purple-600">OVO</span>
                <span class="px-2.5 py-1 bg-white rounded-lg border border-slate-200/80 text-orange-600">ShopeePay</span>
            </div>
        </div>

        <!-- Step Guide -->
        <div class="rounded-2xl border border-slate-200/70 bg-white p-4 space-y-2 text-left">
            <h4 class="text-xs font-extrabold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-gold-600"></i>
                <span>Cara Membayar QRIS:</span>
            </h4>
            <ol class="text-xs text-slate-600 space-y-1 list-decimal list-inside leading-relaxed">
                <li>Buka aplikasi <strong>Mobile Banking</strong> atau <strong>E-Wallet</strong> Anda.</li>
                <li>Pilih menu <strong>Bayar / Scan QRIS</strong>.</li>
                <li>Scan kode QR di atas atau unggah gambar QR dari galeri HP Anda.</li>
                <li>Periksa nominal <strong>Rp {{ number_format($vote->amount, 0, ',', '.') }}</strong> dan selesaikan transaksi.</li>
            </ol>
        </div>

        <!-- Cancel Link -->
        <div class="text-center space-y-2 pt-1">
            <a href="{{ route('event.show', $event->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-900 transition-colors">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Halaman Event</span>
            </a>
        </div>
    </div>
</div>
@endsection

@push('modals')
<!-- Payment Success Modal -->
<div id="payment-success-modal" class="modal-backdrop fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4">
    <div class="modal-panel bg-white rounded-3xl p-8 max-w-sm w-full text-center shadow-2xl border border-slate-100 space-y-4">
        <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center mx-auto text-3xl">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="space-y-1">
            <h3 class="text-xl font-extrabold text-slate-950">Pembayaran Berhasil!</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Terima kasih, dukungan suara Anda telah resmi tercatat pada sistem.</p>
        </div>
        <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200/70 text-xs text-emerald-800 font-bold flex items-center justify-center gap-2">
            <i class="fa-solid fa-circle-notch fa-spin"></i>
            <span>Mengalihkan ke halaman hasil...</span>
        </div>
    </div>
</div>
@endpush

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const qrString = @json($vote->qr_string ?? '');

    function renderQrCode(container) {
        if (!container || container.dataset.rendered === 'true') return;
        container.dataset.rendered = 'true';
        container.innerHTML = '';

        const payload = qrString || ('00020101021226580014ID.LINKAJA.WWW01189360091100223030380208102030400303UMI51440014ID.CO.QRIS.WWW0215ID10200532438040303UMI5204581253033605404{{ $vote->amount }}5802ID5910eVoters.id6005Bogor61051696062180714{{ $vote->payment_ref }}6304A1B2');

        new QRCode(container, {
            text: payload,
            width: 220,
            height: 220,
            colorDark: '#0f172a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    }

    function handleQrImageError(imgEl) {
        imgEl.style.display = 'none';
        const canvasEl = document.getElementById('qrcode-canvas');
        if (canvasEl) {
            canvasEl.classList.remove('hidden');
            renderQrCode(canvasEl);
        }
    }

    const qrImg = document.getElementById('qris-image');
    const qrCanvas = document.getElementById('qrcode-canvas');
    if (!qrImg && qrCanvas) {
        renderQrCode(qrCanvas);
    }

    // 15-Minute Countdown
    let duration = 15 * 60;
    const countdownEl = document.getElementById('countdown');
    const countdownInterval = setInterval(() => {
        let minutes = Math.floor(duration / 60);
        let seconds = duration % 60;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;
        if (countdownEl) countdownEl.textContent = `${minutes}:${seconds}`;
        if (duration <= 0) {
            clearInterval(countdownInterval);
            if (countdownEl) countdownEl.textContent = 'Kedaluwarsa';
        }
        duration--;
    }, 1000);

    // Real-time Status Polling (pauses automatically while tab is hidden)
    const statusUrl = '{{ route("vote.status", $vote->id) }}';
    let isChecking = false;
    let pollInterval = setInterval(checkPaymentStatus, 2500);

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            checkPaymentStatus();
        }
    });

    async function checkPaymentStatus() {
        if (isChecking || document.hidden) return;
        isChecking = true;
        try {
            const response = await fetch(statusUrl, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (response.ok) {
                const data = await response.json();
                if (data.is_completed) {
                    clearInterval(pollInterval);
                    showSuccessModal(data.redirect_url);
                }
            }
        } catch (e) {
            console.error('Polling error:', e);
        } finally {
            isChecking = false;
        }
    }

    function checkStatusManual() {
        const btn = document.getElementById('btn-check-status');
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-xs"></i><span>Memeriksa...</span>';

        fetch(statusUrl)
            .then(res => res.json())
            .then(data => {
                btn.innerHTML = '<i class="fa-solid fa-arrows-rotate text-xs text-slate-500"></i><span>Cek Status</span>';
                if (data.is_completed) {
                    showSuccessModal(data.redirect_url);
                } else if (window.showAppToast) {
                    window.showAppToast('Pembayaran belum terdeteksi. Silakan selesaikan scan QRIS Anda.', 'info');
                }
            })
            .catch(() => {
                btn.innerHTML = '<i class="fa-solid fa-arrows-rotate text-xs text-slate-500"></i><span>Cek Status</span>';
                if (window.showAppToast) {
                    window.showAppToast('Gagal memeriksa status, silakan coba sesaat lagi.', 'error');
                }
            });
    }

    function showSuccessModal(redirectUrl) {
        const badge = document.getElementById('payment-status-badge');
        if (badge) {
            badge.className = 'inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200';
            badge.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600"></i><span>Pembayaran Berhasil</span>';
        }

        const modal = document.getElementById('payment-success-modal');
        if (modal) {
            modal.classList.add('is-open');
        }

        setTimeout(() => {
            window.location.href = redirectUrl || '{{ route("event.results", $vote->event->slug) }}';
        }, 2000);
    }

    function copyAmount(amount) {
        navigator.clipboard.writeText(amount).then(() => {
            if (window.showAppToast) {
                window.showAppToast('Nominal Rp ' + parseInt(amount).toLocaleString('id-ID') + ' disalin!', 'success');
            }
        });
    }

    function handleDownloadClick(e) {
        const img = document.getElementById('qris-image');
        if (!img || img.classList.contains('hidden') || !img.src) {
            e.preventDefault();
            const canvas = document.querySelector('#qrcode-canvas canvas');
            const qrCanvasImg = document.querySelector('#qrcode-canvas img');
            if (canvas) {
                const link = document.createElement('a');
                link.href = canvas.toDataURL('image/png');
                link.download = 'QRIS-eVoters-{{ $vote->payment_ref }}.png';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            } else if (qrCanvasImg && qrCanvasImg.src) {
                const link = document.createElement('a');
                link.href = qrCanvasImg.src;
                link.download = 'QRIS-eVoters-{{ $vote->payment_ref }}.png';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
            return false;
        }
        return true;
    }
</script>

<style>
    @keyframes scanLaser {
        0%, 100% { top: 4%; opacity: 0.5; }
        50% { top: 94%; opacity: 1; }
    }
    .animate-scan {
        animation: scanLaser 3s ease-in-out infinite;
    }
</style>
@endsection
