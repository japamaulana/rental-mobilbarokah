import '@fontsource/outfit/400.css';
import '@fontsource/outfit/500.css';
import '@fontsource/outfit/600.css';
import '@fontsource/outfit/700.css';
import 'bootstrap-icons/font/bootstrap-icons.css';

// ---------------------------------------------------------------------------
// Menu mobile
// ---------------------------------------------------------------------------
const menuButton = document.getElementById('mobile-menu-btn');
const menu = document.getElementById('mobile-menu');
const menuIcon = document.getElementById('mobile-menu-icon');

function setMenu(open) {
    if (!menuButton || !menu) return;
    menu.hidden = !open;
    menuButton.setAttribute('aria-expanded', String(open));
    const label = document.getElementById('mobile-menu-label');
    if (label) label.textContent = open ? 'Tutup' : 'Menu';
    menuIcon?.classList.toggle('bi-list', !open);
    menuIcon?.classList.toggle('bi-x-lg', open);
}

// ---------------------------------------------------------------------------
// Filter harga & tahun: dilipat di ponsel, selalu terbuka di layar lebar (judul lipatannya disembunyikan).
// ---------------------------------------------------------------------------
const filterMore = document.getElementById('filter-more');

if (filterMore) {
    const wide = window.matchMedia('(min-width: 768px)');
    const summary = filterMore.querySelector('summary');
    const applyWidth = () => {
        if (wide.matches) filterMore.open = true;
        summary.hidden = wide.matches;
    };
    applyWidth();
    wide.addEventListener('change', applyWidth);
}

// ---------------------------------------------------------------------------
// Bilah pesan di ponsel: disembunyikan selama tombol pesan di hero masih terlihat.
// Tanpa JavaScript atau IntersectionObserver, bilah tetap tampil seperti biasa.
// ---------------------------------------------------------------------------
const mobileBar = document.getElementById('mobile-bar');
const revealAfter = mobileBar?.dataset.revealAfter ? document.getElementById(mobileBar.dataset.revealAfter) : null;

if (mobileBar && revealAfter && 'IntersectionObserver' in window) {
    const setBar = (visible) => {
        mobileBar.classList.toggle('translate-y-full', !visible);
        mobileBar.inert = !visible;
        mobileBar.setAttribute('aria-hidden', String(!visible));
    };
    new IntersectionObserver(([entry]) => {
        // Muncul hanya setelah tombol hero lewat ke atas, bukan saat halaman baru dibuka.
        setBar(!entry.isIntersecting && entry.boundingClientRect.top < 0);
    }).observe(revealAfter);
}

if (menuButton && menu) {
    menuButton.addEventListener('click', () => setMenu(menu.hidden));
    menu.addEventListener('click', (e) => {
        if (e.target.closest('a')) setMenu(false);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !menu.hidden) {
            setMenu(false);
            menuButton.focus();
        }
    });
    document.addEventListener('click', (e) => {
        if (!menu.hidden && !menu.contains(e.target) && !menuButton.contains(e.target)) setMenu(false);
    });
}

// ---------------------------------------------------------------------------
// Pencarian armada tanpa reload. Tanpa JavaScript, form tetap bekerja sebagai GET biasa.
// ---------------------------------------------------------------------------
const searchForm = document.getElementById('search-form');
const carsGrid = document.getElementById('cars-grid');
const pagination = document.getElementById('cars-pagination');
const statusText = document.getElementById('search-status');
const loading = document.getElementById('loading');
const noResults = document.getElementById('no-results');
const errorBox = document.getElementById('search-error');
const errorDetail = document.getElementById('search-error-detail');
const retryButton = document.getElementById('search-retry');
const whatsappNumber = carsGrid?.dataset.whatsapp ?? '';

let lastPage = 1;
let activeRequest = null;

const show = (el, display = 'block') => { if (el) { el.classList.remove('hidden'); el.classList.add(display); } };
const hide = (el, display = 'block') => { if (el) { el.classList.add('hidden'); el.classList.remove(display); } };

function filterParams(page = 1) {
    const params = new URLSearchParams(new FormData(searchForm));
    for (const [key, value] of [...params.entries()]) {
        if (value === '') params.delete(key);
    }
    if (page > 1) params.set('page', String(page));
    return params;
}

async function performSearch(page = 1) {
    if (!searchForm || !carsGrid) return;

    lastPage = page;
    activeRequest?.abort();
    activeRequest = new AbortController();

    const params = filterParams(page);
    const hasFilter = [...params.keys()].some((k) => k !== 'page');

    show(loading, 'flex');
    hide(errorBox);
    hide(noResults);
    carsGrid.setAttribute('aria-busy', 'true');

    try {
        const response = await fetch(`/search?${params}`, {
            headers: { Accept: 'application/json' },
            signal: activeRequest.signal,
        });

        if (!response.ok) {
            throw new Error(response.status === 429
                ? 'Terlalu banyak pencarian dalam satu menit. Tunggu sebentar, lalu coba lagi.'
                : 'Server sedang bermasalah. Coba lagi beberapa saat lagi.');
        }

        const data = await response.json();
        carsGrid.innerHTML = data.cars.map(createCarCard).join('');
        renderPagination(data.current_page, data.last_page);

        if (statusText) {
            statusText.textContent = `${data.count} mobil${hasFilter ? ' cocok dengan filter' : ''}`;
        }
        if (data.cars.length === 0) show(noResults);

        // URL ikut berubah supaya hasil filter bisa dibagikan dan tombol Back bekerja.
        history.replaceState(null, '', `${location.pathname}${params.size ? `?${params}` : ''}#armada`);
    } catch (error) {
        if (error.name === 'AbortError') return;
        if (errorDetail) {
            errorDetail.textContent = error instanceof TypeError
                ? 'Periksa koneksi internet, lalu coba lagi.'
                : error.message;
        }
        show(errorBox);
    } finally {
        hide(loading, 'flex');
        carsGrid.removeAttribute('aria-busy');
    }
}

function renderPagination(current, last) {
    if (!pagination) return;
    if (last <= 1) {
        pagination.innerHTML = '';
        return;
    }

    const button = (label, page, disabled) => `
        <button type="button" data-page="${page}" ${disabled ? 'disabled' : ''}
            class="btn-outline disabled:border-line disabled:text-muted disabled:hover:bg-transparent">
            ${label}
        </button>`;

    pagination.innerHTML = `
        <nav class="flex items-center justify-center gap-4" aria-label="Halaman armada">
            ${button('Sebelumnya', current - 1, current <= 1)}
            <span class="text-muted">Halaman ${current} dari ${last}</span>
            ${button('Berikutnya', current + 1, current >= last)}
        </nav>`;
}

if (searchForm) {
    searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        performSearch();
    });

    let debounce;
    searchForm.addEventListener('input', () => {
        clearTimeout(debounce);
        debounce = setTimeout(() => performSearch(), 500);
    });

    const resetFilters = (e) => {
        e.preventDefault();
        searchForm.reset();
        searchForm.querySelectorAll('input').forEach((input) => { input.value = ''; });
        searchForm.querySelector('select').value = '';
        performSearch();
    };
    document.getElementById('reset-button')?.addEventListener('click', resetFilters);
    noResults?.addEventListener('click', (e) => {
        if (e.target.closest('[data-reset-filter]')) resetFilters(e);
    });

    retryButton?.addEventListener('click', () => performSearch(lastPage));

    pagination?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-page]');
        if (btn && !btn.disabled) {
            performSearch(Number(btn.dataset.page));
            document.getElementById('armada')?.scrollIntoView();
        }
    });
}

// Semua data dari server di-escape sebelum masuk ke innerHTML.
function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

const rupiah = (n) => Number(n).toLocaleString('id-ID');

// Harus sama dengan resources/views/partials/car-card.blade.php
function createCarCard(car) {
    const name = escapeHtml(car.name);
    const year = escapeHtml(car.year);
    const detail = escapeHtml(car.detail_url);
    const wa = `https://wa.me/${encodeURIComponent(whatsappNumber)}?text=${encodeURIComponent(`Halo, saya mau sewa ${car.name} (${car.year}). Apakah tersedia?`)}`;
    const image = car.image_url
        ? `<img src="${escapeHtml(car.image_url)}" alt="" width="640" height="480" loading="lazy" decoding="async" class="size-full object-cover">`
        : `<span class="flex size-full items-center justify-center text-5xl text-field"><i class="bi bi-car-front" aria-hidden="true"></i></span>`;

    return `
        <article class="flex flex-col rounded-3xl bg-white p-3 ring-1 ring-line transition-shadow hover:ring-brand-200">
            <a href="${detail}" class="block aspect-[4/3] overflow-hidden rounded-2xl bg-brand-50" tabindex="-1" aria-hidden="true">${image}</a>
            <div class="flex flex-1 flex-col px-2 pb-2 pt-4">
                <h3 class="text-2xl">
                    <a href="${detail}" class="hover:text-brand-700 hover:underline hover:underline-offset-4">${name}</a>
                </h3>
                <ul class="mb-4 mt-2 flex flex-wrap gap-2" aria-label="Spesifikasi">
                    <li class="chip bg-brand-50 text-brand-700">${escapeHtml(car.transmission)}</li>
                    <li class="chip bg-brand-50 text-brand-700">Tahun ${year}</li>
                </ul>
                <div class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
                    <p>
                        <span class="text-2xl font-bold">Rp ${rupiah(car.price_per_day)}</span>
                        <span class="text-sm text-muted">/hari</span>
                    </p>
                    <div class="flex items-center gap-1">
                        <a href="${detail}" class="btn-quiet px-3">Detail<span class="sr-only"> ${name} ${year}</span></a>
                        <a href="${wa}" target="_blank" rel="noopener noreferrer" class="btn-brand">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Pesan<span class="sr-only"> ${name} ${year}</span>
                        </a>
                    </div>
                </div>
            </div>
        </article>`;
}

// ---------------------------------------------------------------------------
// Form "Cek mobil kosong": tidak ada sistem booking, jadi isian dirangkai menjadi pesan WhatsApp.
// ---------------------------------------------------------------------------
const bookingForm = document.getElementById('booking-form');

if (bookingForm) {
    const start = bookingForm.querySelector('#b-start');
    const end = bookingForm.querySelector('#b-end');
    const error = document.getElementById('booking-error');

    // Tanggal kembali tidak boleh sebelum tanggal ambil.
    start.addEventListener('change', () => {
        end.min = start.value || end.min;
        if (end.value && end.value < start.value) end.value = start.value;
    });

    const formatDate = (iso) => new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
    });

    bookingForm.addEventListener('submit', (e) => {
        e.preventDefault();
        error.textContent = '';

        if (!bookingForm.reportValidity()) return;
        if (end.value < start.value) {
            error.textContent = 'Tanggal kembali harus sama atau setelah tanggal ambil.';
            end.focus();
            return;
        }

        const car = bookingForm.querySelector('#b-car').value;
        const pickup = bookingForm.querySelector('#b-pickup').value;
        const days = Math.round((new Date(end.value) - new Date(start.value)) / 86400000) + 1;
        const lines = [
            'Halo, saya mau tanya mobil yang kosong.',
            `Mobil: ${car || 'belum tahu, mohon dibantu pilihkan'}`,
            `Ambil: ${formatDate(start.value)}`,
            `Kembali: ${formatDate(end.value)} (${days} hari)`,
            `Cara ambil: ${pickup}`,
        ];
        const url = `https://wa.me/${encodeURIComponent(bookingForm.dataset.whatsapp)}?text=${encodeURIComponent(lines.join('\n'))}`;
        window.open(url, '_blank', 'noopener');
    });
}
