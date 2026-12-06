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
