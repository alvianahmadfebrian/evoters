// Smooth UI interactions, scroll-reveal observer, sticky header, and global toast helper

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Navbar Elevation on Scroll
    const nav = document.getElementById('main-navbar');
    if (nav) {
        const updateNav = () => {
            if (window.scrollY > 12) {
                nav.classList.add('is-scrolled');
            } else {
                nav.classList.remove('is-scrolled');
            }
        };
        updateNav();
        window.addEventListener('scroll', updateNav, { passive: true });
    }

    // 2. Smooth Mobile Drawer Toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.toggle('is-open');
            mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            const icon = mobileBtn.querySelector('i');
            if (icon) {
                icon.className = isOpen ? 'fa-solid fa-xmark text-lg' : 'fa-solid fa-bars text-lg';
            }
        });
    }

    // 3. Scroll-Reveal Staggered Observer
    const revealItems = document.querySelectorAll('[data-reveal]');
    if (revealItems.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = entry.target.getAttribute('data-reveal-delay');
                        if (delay) {
                            entry.target.style.transitionDelay = `${delay}ms`;
                        }
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
        );

        revealItems.forEach((el) => observer.observe(el));
    } else {
        revealItems.forEach((el) => el.classList.add('is-visible'));
    }

    // 4. Auto-dismiss flash alerts gently after 6 seconds
    const autoDismissAlerts = document.querySelectorAll('[data-auto-dismiss]');
    autoDismissAlerts.forEach((alertEl) => {
        setTimeout(() => {
            alertEl.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            alertEl.style.opacity = '0';
            alertEl.style.transform = 'translateY(-8px)';
            setTimeout(() => alertEl.remove(), 400);
        }, 6500);
    });

    // 5. Lazy-boot 3D WebGL Hand + Smartphone Voting Scene on Homepage after initial paint
    const heroCanvas = document.getElementById('hero-voting-webgl');
    if (heroCanvas) {
        let booted = false;
        const bootWebGL = () => {
            if (booted) return;
            booted = true;
            const loadScene = () => {
                import('./hero-webgl.js').then(({ initHeroVotingWebGL }) => {
                    initHeroVotingWebGL('hero-voting-webgl');
                });
            };
            if ('requestIdleCallback' in window) {
                requestIdleCallback(loadScene, { timeout: 250 });
            } else {
                setTimeout(loadScene, 40);
            }
        };

        if ('IntersectionObserver' in window) {
            const heroObs = new IntersectionObserver(
                (entries) => {
                    if (entries.some((e) => e.isIntersecting)) {
                        heroObs.disconnect();
                        bootWebGL();
                    }
                },
                { rootMargin: '120px' }
            );
            heroObs.observe(heroCanvas);
        } else {
            bootWebGL();
        }
    }

    // 6. Live Event Countdown Timers (before start -> countdown to start; once started -> countdown to end)
    const countdownEls = document.querySelectorAll('[data-event-countdown]');
    if (countdownEls.length > 0) {
        const pad2 = (n) => String(Math.max(0, Math.floor(n))).padStart(2, '0');
        const formatDiff = (ms) => {
            const totalSec = Math.max(0, Math.floor(ms / 1000));
            const days = Math.floor(totalSec / 86400);
            const hours = Math.floor((totalSec % 86400) / 3600);
            const mins = Math.floor((totalSec % 3600) / 60);
            const secs = totalSec % 60;
            return days > 0
                ? `${days}h ${pad2(hours)}j ${pad2(mins)}m ${pad2(secs)}d`
                : `${pad2(hours)}j ${pad2(mins)}m ${pad2(secs)}d`;
        };

        const tickCountdowns = () => {
            const now = Date.now();
            countdownEls.forEach((el) => {
                const startStr = el.getAttribute('data-start');
                const endStr = el.getAttribute('data-end');
                const startMs = startStr ? Date.parse(startStr) : NaN;
                const endMs = endStr ? Date.parse(endStr) : NaN;
                const labelEl = el.querySelector('[data-cd-label]');
                const timeEl = el.querySelector('[data-cd-time]');
                const dotEl = el.querySelector('[data-cd-dot]');
                if (!labelEl || !timeEl) return;

                if (!Number.isNaN(startMs) && now < startMs) {
                    labelEl.textContent = 'Mulai dalam';
                    timeEl.textContent = formatDiff(startMs - now);
                    el.className = 'flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-amber-50/90 border border-amber-200/80 text-xs';
                    labelEl.className = 'font-bold text-amber-800 inline-flex items-center gap-1.5';
                    timeEl.className = 'font-mono font-extrabold text-amber-900 tracking-tight';
                    if (dotEl) dotEl.className = 'w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse';
                } else if (!Number.isNaN(endMs) && now < endMs) {
                    labelEl.textContent = 'Berakhir dalam';
                    timeEl.textContent = formatDiff(endMs - now);
                    el.className = 'flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-[#162750]/[0.05] border border-[#162750]/15 text-xs';
                    labelEl.className = 'font-bold text-[#162750] inline-flex items-center gap-1.5';
                    timeEl.className = 'font-mono font-extrabold text-slate-950 tracking-tight';
                    if (dotEl) dotEl.className = 'w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse';
                } else if (!Number.isNaN(endMs) && now >= endMs) {
                    labelEl.textContent = 'Voting Berakhir';
                    timeEl.textContent = 'Selesai';
                    el.className = 'flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-slate-100 border border-slate-200/80 text-xs';
                    labelEl.className = 'font-bold text-slate-500 inline-flex items-center gap-1.5';
                    timeEl.className = 'font-mono font-bold text-slate-500';
                    if (dotEl) dotEl.className = 'w-1.5 h-1.5 rounded-full bg-slate-400';
                } else {
                    labelEl.textContent = 'Voting Sedang Dibuka';
                    timeEl.textContent = 'LIVE';
                    el.className = 'flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-emerald-50/80 border border-emerald-200/80 text-xs';
                    labelEl.className = 'font-bold text-emerald-800 inline-flex items-center gap-1.5';
                    timeEl.className = 'font-mono font-extrabold text-emerald-700';
                    if (dotEl) dotEl.className = 'w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse';
                }
            });
        };

        tickCountdowns();
        setInterval(tickCountdowns, 1000);
    }
});

// Global modern toast notification helper (replaces jarring alert() popups)
window.showAppToast = function (message, type = 'success') {
    let container = document.getElementById('evoters-toast-stack');
    if (!container) {
        container = document.createElement('div');
        container.id = 'evoters-toast-stack';
        container.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 sm:left-auto sm:translate-x-0 sm:right-6 z-[10000] flex flex-col gap-2.5 pointer-events-none px-4 sm:px-0 w-full sm:w-auto max-w-sm';
        document.body.appendChild(container);
    }

    const iconMap = {
        success: '<i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>',
        info: '<i class="fa-solid fa-circle-info text-amber-400 text-sm"></i>',
        error: '<i class="fa-solid fa-circle-exclamation text-rose-400 text-sm"></i>',
    };

    const toast = document.createElement('div');
    toast.className = 'pointer-events-auto bg-slate-900/95 backdrop-blur-md text-white border border-white/10 px-4 py-3 rounded-2xl shadow-2xl flex items-center gap-3 text-xs font-semibold transform translate-y-4 opacity-0 transition-all duration-300';
    toast.innerHTML = `
        <span class="flex-shrink-0">${iconMap[type] || iconMap.info}</span>
        <span class="leading-snug flex-grow">${message}</span>
    `;

    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-4', 'opacity-0');
    });

    setTimeout(() => {
        toast.classList.add('translate-y-3', 'opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 3400);
};

// Self-hosted ISO/IEC 18004 QR Code helper (lazy-loaded via Vite, zero external CDN dependency)
let _qrLibPromise = null;
window.renderEvotersQrToCanvas = async function (canvas, text, opts = {}) {
    if (!_qrLibPromise) {
        _qrLibPromise = import('qrcode');
    }
    const mod = await _qrLibPromise;
    const QR = mod.default || mod;
    return QR.toCanvas(canvas, text, {
        width: 560,
        margin: 2,
        errorCorrectionLevel: 'H',
        color: { dark: '#0f172a', light: '#ffffff' },
        ...opts,
    });
};
window.dispatchEvent(new Event('evoters-qr-ready'));

// Anti-Inspect & DevTools Deterrent (active on production domains; skipped on localhost for dev convenience)
(function initAntiInspect() {
    const host = window.location.hostname;
    if (host === 'localhost' || host === '127.0.0.1' || host.endsWith('.test')) {
        return;
    }

    // Block right-click context menu except inside editable inputs/textareas
    document.addEventListener('contextmenu', (e) => {
        const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
        if (tag === 'input' || tag === 'textarea' || e.target?.isContentEditable) {
            return;
        }
        e.preventDefault();
    });

    // Prevent dragging images out of the page
    document.addEventListener('dragstart', (e) => {
        if (e.target && e.target.tagName && e.target.tagName.toLowerCase() === 'img') {
            e.preventDefault();
        }
    });

    // Block DevTools, View Source, and Save Page shortcuts
    document.addEventListener('keydown', (e) => {
        const key = (e.key || '').toUpperCase();
        const ctrlOrMeta = e.ctrlKey || e.metaKey;

        if (
            e.key === 'F12' ||
            (ctrlOrMeta && e.shiftKey && ['I', 'J', 'C', 'K'].includes(key)) ||
            (e.metaKey && e.altKey && ['I', 'J', 'C', 'U'].includes(key)) ||
            (ctrlOrMeta && ['U', 'S'].includes(key))
        ) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    }, true);
})();
