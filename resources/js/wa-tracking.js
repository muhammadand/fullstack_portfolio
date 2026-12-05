/**
 * Klik tombol WhatsApp ke nomor Scalify (halaman publik, <body data-wa-track>):
 *  1. Pesan WA diberi keterangan halaman asal, mis. "(dari: Biaya Website UMKM 2026)", jadi saat chat masuk
 *     langsung ketahuan calon klien datang dari artikel/halaman mana.
 *  2. Klik dicatat ke /api/track/wa-click (laporan admin "Leads WhatsApp").
 * Nomor lain (mis. WA prospek di dashboard partner) tidak disentuh. Tambahkan data-wa-source="off" untuk melewati.
 */
const SKIP_PATHS = /^\/(admin|partner|affiliate|customer|login|register)/;
const UTM_KEY = 'scalify_utm';

function numbers() {
    return (document.body.dataset.waNumbers || '').split(',').filter(Boolean);
}

function rememberUtm() {
    try {
        const p = new URLSearchParams(location.search);
        if (p.get('utm_source') || p.get('gclid') || p.get('fbclid')) {
            sessionStorage.setItem(UTM_KEY, JSON.stringify({
                utm_source: p.get('utm_source') || (p.get('gclid') ? 'google-ads' : 'facebook-ads'),
                utm_medium: p.get('utm_medium') || (p.get('gclid') || p.get('fbclid') ? 'cpc' : ''),
                utm_campaign: p.get('utm_campaign') || '',
            }));
        }
        if (!sessionStorage.getItem('scalify_ref') && document.referrer) {
            sessionStorage.setItem('scalify_ref', document.referrer);
        }
    } catch (e) { /* storage diblokir: abaikan */ }
}

function utm() {
    try {
        return JSON.parse(sessionStorage.getItem(UTM_KEY) || '{}');
    } catch (e) {
        return {};
    }
}

function pageLabel(link) {
    const custom = link.dataset.waSource;
    if (custom) return custom;
    const h1 = document.querySelector('main h1, h1');
    const text = (h1 ? h1.textContent : document.title).replace(/\s+/g, ' ').trim();
    return text.length > 80 ? text.slice(0, 77) + '…' : text;
}

function parse(href) {
    try {
        const url = new URL(href, location.href);
        let number = '';
        if (/(^|\.)wa\.me$/.test(url.hostname)) number = url.pathname.replace(/\D/g, '');
        else if (/whatsapp\.com$/.test(url.hostname)) number = (url.searchParams.get('phone') || '').replace(/\D/g, '');
        return number ? { url, number } : null;
    } catch (e) {
        return null;
    }
}

function onClick(event) {
    const link = event.target.closest && event.target.closest('a[href]');
    if (!link || link.dataset.waSource === 'off') return;
    const wa = parse(link.getAttribute('href'));
    if (!wa || !numbers().includes(wa.number)) return;

    const label = pageLabel(link);
    const marker = '(dari: ';
    const text = wa.url.searchParams.get('text') || 'Halo Scalify, saya ingin konsultasi.';
    if (label && !text.includes(marker)) {
        wa.url.searchParams.set('text', `${text}\n\n${marker}${label})`);
        link.setAttribute('href', wa.url.toString());
    }

    let referrer = '';
    try { referrer = sessionStorage.getItem('scalify_ref') || document.referrer; } catch (e) { referrer = document.referrer; }

    const payload = JSON.stringify({
        path: location.pathname,
        title: label,
        placement: link.dataset.waPlacement || '',
        number: wa.number,
        referrer,
        ...utm(),
    });
    const endpoint = '/api/track/wa-click';
    if (navigator.sendBeacon) {
        navigator.sendBeacon(endpoint, new Blob([payload], { type: 'application/json' }));
    } else {
        fetch(endpoint, { method: 'POST', body: payload, headers: { 'Content-Type': 'application/json' }, keepalive: true }).catch(() => {});
    }
}

export function initWaTracking() {
    if (!document.body || !('waTrack' in document.body.dataset) || SKIP_PATHS.test(location.pathname)) return;
    rememberUtm();
    document.addEventListener('click', onClick, true);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initWaTracking);
} else {
    initWaTracking();
}
