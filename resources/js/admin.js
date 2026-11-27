import '@fontsource/outfit/400.css';
import '@fontsource/outfit/500.css';
import '@fontsource/outfit/600.css';
import '@fontsource/outfit/700.css';
import 'bootstrap-icons/font/bootstrap-icons.css';

// Konfirmasi sebelum submit form yang punya atribut data-confirm.
// Pengganti onsubmit="return confirm(...)" yang diblokir Content-Security-Policy.
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

// Foto dari kamera HP biasanya 3 sampai 5 MB, di atas batas upload 2 MB.
// Foto besar diperkecil di browser (sisi terpanjang 1600 px, JPEG) sebelum dikirim,
// foto yang terlalu kecil langsung diberi tahu tanpa menunggu server.
const MAX_SIDE = 1600;
const MAX_BYTES = 1.9 * 1024 * 1024;

document.querySelectorAll('input[type="file"][data-photo]').forEach((input) => {
    const status = document.getElementById(input.dataset.photoStatus);
    const minW = Number(input.dataset.minWidth);
    const minH = Number(input.dataset.minHeight);
    const say = (text, isError = false) => {
        if (!status) return;
        status.textContent = text;
        status.classList.toggle('font-semibold', isError);
    };

    input.addEventListener('change', async () => {
        const file = input.files?.[0];
        input.setCustomValidity('');
        if (!file) return say('');

        let bitmap;
        try {
            bitmap = await createImageBitmap(file);
        } catch {
            return say('File ini tidak bisa dibaca sebagai gambar. Pilih foto JPG atau PNG.', true);
        }

        if (bitmap.width < minW || bitmap.height < minH) {
            const msg = `Foto ini ${bitmap.width} x ${bitmap.height} px, terlalu kecil. Minimal ${minW} x ${minH} px supaya tidak buram.`;
            input.setCustomValidity(msg);
            input.reportValidity();
            return say(msg, true);
        }

        const scale = Math.min(1, MAX_SIDE / Math.max(bitmap.width, bitmap.height));
        if (scale === 1 && file.size <= MAX_BYTES) {
            return say(`Foto siap diunggah (${bitmap.width} x ${bitmap.height} px).`);
        }

        say('Memperkecil foto...');
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(bitmap.width * scale);
        canvas.height = Math.round(bitmap.height * scale);
        canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.85));

        const resized = new File([blob], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' });
        const transfer = new DataTransfer();
        transfer.items.add(resized);
        input.files = transfer.files;

        const mb = (resized.size / 1024 / 1024).toFixed(1).replace('.', ',');
        say(`Foto diperkecil jadi ${canvas.width} x ${canvas.height} px (${mb} MB) dan siap diunggah.`);
    });
});

// Sidebar admin di layar kecil: buka/tutup, Escape menutup, fokus kembali ke tombol pembuka.
const sidebar = document.getElementById('admin-sidebar');
const backdrop = document.getElementById('admin-sidebar-backdrop');
const openButton = document.getElementById('admin-sidebar-open');
const closeButton = document.getElementById('admin-sidebar-close');

function setSidebar(open) {
    if (!sidebar) return;
    sidebar.classList.toggle('-translate-x-full', !open);
    backdrop?.classList.toggle('hidden', !open);
    openButton?.setAttribute('aria-expanded', String(open));
    if (open) {
        closeButton?.focus();
    } else {
        openButton?.focus();
    }
}

openButton?.addEventListener('click', () => setSidebar(true));
closeButton?.addEventListener('click', () => setSidebar(false));
backdrop?.addEventListener('click', () => setSidebar(false));
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && backdrop && !backdrop.classList.contains('hidden')) setSidebar(false);
});
