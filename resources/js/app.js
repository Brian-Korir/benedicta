import './bootstrap';

/*
 * Benedicta UI runtime (framework-agnostic vanilla JS).
 * Alpine is provided by Livewire; this file only handles cross-cutting
 * behaviour that must work before/without a server round-trip.
 */

const THEME_KEY = 'benedict-theme';
const SCHOOL_KEY = 'benedict-school';

const schools = () => window.BENEDICT_SCHOOLS || {};

function resolvedTheme(mode) {
    if (mode === 'light' || mode === 'dark') return mode;
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function applyTheme(mode, persist = true) {
    const root = document.documentElement;
    root.classList.toggle('dark', resolvedTheme(mode) === 'dark');
    root.dataset.theme = mode;
    if (persist) localStorage.setItem(THEME_KEY, mode);
}

function applySchool(code, persist = true) {
    const list = schools();
    const school = list[code] || list.benedict || Object.values(list)[0];
    if (!school) return;
    const root = document.documentElement;
    root.dataset.brand = school.brand || 'benedict';
    root.dataset.school = school.code || code;

    document.querySelectorAll('[data-school-name]').forEach((el) => {
        el.textContent = school.name;
    });
    document.querySelectorAll('[data-school-short]').forEach((el) => {
        el.textContent = school.short || school.name;
    });
    document.querySelectorAll('[data-school-initial]').forEach((el) => {
        el.textContent = (school.initial || school.name.charAt(0)).toUpperCase();
    });
    document.querySelectorAll('[data-school-county]').forEach((el) => {
        el.textContent = school.county ? school.county + ' · CBC/CBE' : 'CBC/CBE';
    });
    if (persist) {
        localStorage.setItem(SCHOOL_KEY, school.code || code);
        localStorage.setItem('benedict-brand', school.brand || 'benedict');
    }
}

/* ---------------- Toasts ---------------- */
function toast(message, options = {}) {
    let root = document.getElementById('toast-root');
    if (!root) {
        root = document.createElement('div');
        root.id = 'toast-root';
        root.className =
            'pointer-events-none fixed inset-x-0 bottom-20 z-[90] flex flex-col items-center gap-2 px-4 sm:bottom-6';
        document.body.appendChild(root);
    }

    const tone = options.tone || 'brand';
    const icons = {
        success: 'M4.5 12.75l6 6 9-13.5',
        danger: 'M6 18L18 6M6 6l12 12',
        info: 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
        brand: 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z',
    };
    const toneClasses = {
        success: 'text-emerald-600 dark:text-emerald-400 bg-emerald-500/10',
        danger: 'text-rose-600 dark:text-rose-400 bg-rose-500/10',
        info: 'text-sky-600 dark:text-sky-400 bg-sky-500/10',
        brand: 'text-brand-700 dark:text-brand-300 bg-brand-500/10',
    };

    const el = document.createElement('div');
    el.className =
        'toast-item pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl border border-line bg-elevated px-4 py-3 shadow-pop';
    el.setAttribute('role', 'status');
    el.innerHTML = `
        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full ${toneClasses[tone] || toneClasses.brand}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="${icons[tone] || icons.brand}"/></svg>
        </span>
        <div class="min-w-0 flex-1 text-sm font-medium leading-5 text-ink">${message}</div>
        <button type="button" class="toast-close -mr-1 -mt-1 rounded-lg p-1.5 text-faint transition hover:bg-surface2 hover:text-ink" aria-label="Dismiss">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;

    const remove = () => {
        el.classList.add('leaving');
        setTimeout(() => el.remove(), 240);
    };
    el.querySelector('.toast-close').addEventListener('click', remove);
    root.appendChild(el);
    setTimeout(remove, options.duration || 3600);
}

/* ---------------- Animated counters ---------------- */
function animateCount(el) {
    const target = parseFloat(el.dataset.countTo || '0');
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    const prefix = el.dataset.prefix || '';
    const suffix = el.dataset.suffix || '';
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const format = (n) =>
        prefix +
        new Intl.NumberFormat('en-KE', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        }).format(n) +
        suffix;

    if (reduce) {
        el.textContent = format(target);
        return;
    }
    const start = performance.now();
    const duration = 1100;
    const tick = (now) => {
        const p = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - p, 3);
        el.textContent = format(target * eased);
        if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
}

function initCounters() {
    const els = document.querySelectorAll('[data-count-to]:not([data-counted])');
    if (!('IntersectionObserver' in window)) {
        els.forEach((el) => { el.dataset.counted = '1'; animateCount(el); });
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.dataset.counted = '1';
                animateCount(entry.target);
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.4 });
    els.forEach((el) => io.observe(el));
}

/* ---------------- Top route progress (perceived performance) ---------------- */
function routeBar() {
    let bar = document.getElementById('route-bar');
    if (!bar) {
        bar = document.createElement('div');
        bar.id = 'route-bar';
        document.body.appendChild(bar);
    }
    return {
        start() { bar.classList.remove('done'); bar.classList.add('active'); },
        done() { bar.classList.remove('active'); bar.classList.add('done'); },
    };
}

document.addEventListener('DOMContentLoaded', () => {
    // Theme toggles (event delegation, works without Alpine)
    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('[data-theme-toggle]');
        if (toggle) {
            const current = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
            applyTheme(current === 'dark' ? 'light' : 'dark');
        }

        const soon = e.target.closest('[data-soon]');
        if (soon) {
            e.preventDefault();
            const name = soon.dataset.soon || 'This module';
            toast(`<strong>${name}</strong> is wired into the blueprint and lands in the next build slice.`, { tone: 'info' });
        }
    });

    // Initialise school branding after DOM (head script already set data-brand)
    const savedSchool = localStorage.getItem(SCHOOL_KEY);
    if (savedSchool) applySchool(savedSchool, false);

    initCounters();

    // Re-scan counters after Livewire updates
    if (window.Livewire) {
        window.Livewire.hook('morph.updated', () => initCounters());
    }

    // Service worker (installable PWA shell). Localhost is a secure context.
    if ('serviceWorker' in navigator && ['http:', 'https:'].includes(location.protocol)) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
    }

    // Hide route bar when leaving
    window.addEventListener('pageshow', () => routeBar().done());
});

// Expose a tiny API for Alpine / inline handlers
window.BenedictUI = {
    applyTheme,
    applySchool,
    toast,
    routeBar,
    toggleTheme() {
        const current = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        applyTheme(current === 'dark' ? 'light' : 'dark');
    },
    setSchool(code) {
        applySchool(code);
        const s = schools()[code];
        if (s) toast(`Switched to <strong>${s.name}</strong> — branding, data scope and theme update per school.`, { tone: 'brand' });
    },
};
window.toast = toast;
