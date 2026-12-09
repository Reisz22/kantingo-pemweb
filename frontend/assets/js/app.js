'use strict';

/**
 * Validasi form Bootstrap (.needs-validation) lewat event delegation.
 */
function initValidasiBootstrap() {
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form.matches('.needs-validation')) return;

        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });
}

/**
 * Konfirmasi aksi untuk form atau tombol beratribut data-konfirmasi="pesan".
 */
function initKonfirmasi() {
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form.matches('form[data-konfirmasi]')) return;

        const pesan = form.dataset.konfirmasi || 'Yakin melanjutkan aksi ini?';
        if (!window.confirm(pesan)) {
            e.preventDefault();
        }
    });

    document.addEventListener('click', (e) => {
        const tombol = e.target.closest('[data-konfirmasi]:not(form)');
        if (!tombol) return;

        const pesan = tombol.dataset.konfirmasi || 'Yakin melanjutkan aksi ini?';
        if (!window.confirm(pesan)) {
            e.preventDefault();
        }
    });
}

/**
 * Preview gambar otomatis untuk input file beratribut data-preview="#idImg".
 */
function initPreviewGambar() {
    document.addEventListener('change', (e) => {
        const input = e.target;
        if (!input.matches('input[type="file"][data-preview]')) return;

        const targetImg = document.querySelector(input.dataset.preview);
        const file = input.files && input.files[0];
        if (!targetImg || !file) return;

        const reader = new FileReader();
        reader.onload = () => {
            targetImg.src = reader.result;
        };
        reader.readAsDataURL(file);
    });
}

/**
 * Stepper jumlah (.qty-stepper) dengan tombol [data-aksi="kurang"|"tambah"] dan input.qty-input.
 */
function initStepper() {
    document.addEventListener('click', (e) => {
        const tombol = e.target.closest('.qty-stepper [data-aksi]');
        if (!tombol) return;

        const stepper = tombol.closest('.qty-stepper');
        const input = stepper ? stepper.querySelector('input.qty-input') : null;
        if (!input) return;

        const min = Number(input.min) || 1;
        const max = input.max ? Number(input.max) : Infinity;
        let nilai = Number(input.value) || min;

        if (tombol.dataset.aksi === 'tambah') {
            nilai = Math.min(max, nilai + 1);
        } else if (tombol.dataset.aksi === 'kurang') {
            nilai = Math.max(min, nilai - 1);
        }

        if (String(nilai) !== input.value) {
            input.value = nilai;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });

    // Jaga agar input manual tidak di bawah nilai min
    document.addEventListener('change', (e) => {
        const input = e.target;
        if (!input.matches('.qty-stepper input.qty-input')) return;

        const min = Number(input.min) || 1;
        const max = input.max ? Number(input.max) : Infinity;
        const nilai = Number(input.value);

        if (Number.isNaN(nilai) || nilai < min) {
            input.value = min;
        } else if (nilai > max) {
            input.value = max;
        }
    });
}

/**
 * Hitung mundur MM:SS tiap detik hingga 00:00 lalu jalankan saatSelesai().
 */
function mulaiHitungMundur(elemen, expiresAtMs, saatSelesai) {
    if (!elemen) return null;

    let timer = null;

    const perbarui = () => {
        const sisaDetik = Math.max(0, Math.floor((expiresAtMs - Date.now()) / 1000));
        const menit = String(Math.floor(sisaDetik / 60)).padStart(2, '0');
        const detik = String(sisaDetik % 60).padStart(2, '0');
        elemen.textContent = `${menit}:${detik}`;

        if (sisaDetik <= 0) {
            if (timer !== null) clearInterval(timer);
            if (typeof saatSelesai === 'function') saatSelesai();
            return false;
        }
        return true;
    };

    if (perbarui()) {
        timer = setInterval(perbarui, 1000);
    }
    return timer;
}

/**
 * Aktifkan hitung mundur otomatis pada elemen [data-expires-at] dan nonaktifkan [data-tombol-bayar] saat habis.
 */
function initHitungMundur() {
    const daftarTimer = document.querySelectorAll('[data-expires-at]');
    daftarTimer.forEach((elemen) => {
        const expiresAtMs = Number(elemen.dataset.expiresAt);
        if (Number.isNaN(expiresAtMs)) return;

        mulaiHitungMundur(elemen, expiresAtMs, () => {
            document.querySelectorAll('[data-tombol-bayar]').forEach((tombol) => {
                tombol.disabled = true;
            });
        });
    });
}

// Inisialisasi semua fitur interaktif saat DOM siap
document.addEventListener('DOMContentLoaded', () => {
    initValidasiBootstrap();
    initKonfirmasi();
    initPreviewGambar();
    initStepper();
    initHitungMundur();
});
