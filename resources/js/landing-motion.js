/**
 * Animasi halus landing page (aktif hanya di dalam [data-motion]).
 *
 *  - Reveal saat scroll: isi tiap <section> muncul fade-up, kartu di dalam grid muncul bergiliran.
 *    Target dipilih otomatis (anak container max-w-*), atau pakai [data-reveal] untuk menentukan sendiri,
 *    dan [data-motion-skip] pada section/elemen untuk melewatinya.
 *  - Elemen yang sudah terlihat saat halaman dibuka tidak disembunyikan (tidak ada kedip).
 *  - Setelah muncul, class animasi dilepas agar efek hover Tailwind tetap jalan normal.
 *  - Angka [data-count] menghitung naik saat terlihat; progress bar tipis mengikuti scroll.
 *  - prefers-reduced-motion → semua dimatikan, konten tampil apa adanya.
 */
const EASE_MS = 800;
const STAGGER_MS = 90;
const MAX_STAGGER = 6;

const isGrid = (el) => /(^|\s)grid(\s|$)/.test(el.className || '');
const skipped = (el) => el.hasAttribute('data-motion-skip') || el.closest('[data-motion-skip]');

function collect(el, depth = 0) {
    const out = [];
    for (const child of el.children) {
        if (['SCRIPT', 'STYLE', 'TEMPLATE'].includes(child.tagName) || skipped(child)) continue;
        if (isGrid(child) && child.children.length >= 2 && child.children.length <= 12) {
            out.push([...child.children]);
        } else if (depth < 2 && [...child.children].some(isGrid)) {
            out.push(...collect(child, depth + 1));
        } else {
            out.push(child);
        }
    }
    return out;
}

function targetsOf(section) {
    const explicit = section.querySelectorAll('[data-reveal]');
    if (explicit.length) return [...explicit].map((el) => (el.hasAttribute('data-reveal-stagger') ? [...el.children] : el));

    const container = [...section.children].find((c) => /max-w-/.test(c.className || '') && !skipped(c));
    return container ? collect(container) : [];
}

function initReveal(root) {
    const fold = window.innerHeight * 0.92;
    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            const el = entry.target;
            observer.unobserve(el);
            el.classList.add('is-in');
            const delay = parseInt(el.style.getPropertyValue('--motion-delay') || '0', 10);
            setTimeout(() => {
                el.classList.remove('motion-reveal', 'is-in');
                el.style.removeProperty('--motion-delay');
            }, EASE_MS + delay + 100);
        }
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

    const hide = (el, delay) => {
        // Yang sudah terlihat / tersembunyi / fixed tidak dianimasikan.
        if (el.getBoundingClientRect().top < fold || el.offsetParent === null) return;
        el.style.setProperty('--motion-delay', `${delay}ms`);
        el.classList.add('motion-reveal');
        observer.observe(el);
    };

    root.querySelectorAll('section').forEach((section) => {
        if (skipped(section)) return;
        let step = 0;
        for (const item of targetsOf(section)) {
            if (Array.isArray(item)) {
                // Kartu satu grid muncul bergiliran (dihitung per baris agar tidak terlalu lama).
                item.forEach((card, i) => hide(card, Math.min(i, MAX_STAGGER) * STAGGER_MS));
                step = 0;
            } else {
                hide(item, Math.min(step++, 3) * STAGGER_MS);
            }
        }
    });
}

function initCounters(root) {
    const els = root.querySelectorAll('[data-count]');
    if (!els.length) return;
    const run = (el) => {
        const target = parseFloat(el.dataset.count);
        const decimals = parseInt(el.dataset.decimals || '0', 10);
        const start = performance.now();
        const duration = 1400;
        const tick = (now) => {
            const t = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = (target * eased).toFixed(decimals);
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) {
                observer.unobserve(e.target);
                run(e.target);
            }
        });
    }, { threshold: 0.6 });
    els.forEach((el) => observer.observe(el));
}

function initProgress() {
    const bar = document.createElement('div');
    bar.className = 'motion-progress';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);
    let ticking = false;
    const update = () => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        bar.style.transform = `scaleX(${max > 0 ? Math.min(1, window.scrollY / max) : 0})`;
        ticking = false;
    };
    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    }, { passive: true });
    update();
}

// Spotlight .card-ui mengikuti kursor: satu listener untuk seluruh halaman, maksimal satu update per frame.
function initSpotlight(root) {
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    let pending = null;
    root.addEventListener('pointermove', (e) => {
        const card = e.target.closest && e.target.closest('.card-ui');
        if (!card) return;
        if (!pending) requestAnimationFrame(() => {
            const { card: c, x, y } = pending;
            const r = c.getBoundingClientRect();
            c.style.setProperty('--mx', `${x - r.left}px`);
            c.style.setProperty('--my', `${y - r.top}px`);
            pending = null;
        });
        pending = { card, x: e.clientX, y: e.clientY };
    }, { passive: true });
}

export function initLandingMotion() {
    const root = document.querySelector('[data-motion]');
    if (!root || !('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    initReveal(root);
    initCounters(root);
    initProgress();
    initSpotlight(root);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLandingMotion);
} else {
    initLandingMotion();
}
