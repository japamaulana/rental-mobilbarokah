<?php

return [
    // Satu sumber untuk data bisnis yang tampil di website, supaya nama dan alamat tidak berbeda antar bagian.
    // Nama, alamat, telepon, email, dan syarat mengikuti brosur resmi (diterima dari pemilik 2026-11-27).
    'name' => 'Barokah Warna-Warni',
    'tagline' => 'Rental Mobil',
    'founded_year' => 2010,
    // Sama dengan pin Google Maps di bawah.
    'address' => 'Jalan Ciherang No. 189, RT 001/RW 006, Desa Wadas, Kec. Telukjambe Timur, Kab. Karawang 41361',
    'address_short' => 'Telukjambe Timur, Karawang',

    // Nomor WhatsApp (ponsel) tujuan pemesanan, format internasional tanpa "+" (contoh: 628123456789)
    'whatsapp_number' => env('WHATSAPP_NUMBER', '628128892853'),
    'phone_display' => env('PHONE_DISPLAY', '0812-8892-853'),

    // Telepon dan faks kantor
    'office_phone_display' => '(0267) 8457550',
    'office_phone_tel' => '+622678457550',

    'email' => 'barokah.warnawarni@gmail.com',

    // Syarat sewa sesuai brosur. Semua dokumen wajib asli.
    'requirements' => [
        'KTP suami dan istri, atau orang tua',
        'SIM (Surat Izin Mengemudi)',
        'KK (Kartu Keluarga)',
        'Surat nikah',
        'Kartu identitas karyawan (ID card)',
        'Tagihan telepon dan listrik',
        'Bersedia difoto',
        'Bersedia menaruh motor',
        'Bersedia disurvei tempat tinggalnya',
    ],
    'requirements_note' => 'Semua persyaratan wajib asli.',

    'social' => [
        'facebook' => 'https://www.facebook.com/muhammadjapa.maulana.5',
        'instagram' => 'https://www.instagram.com/mhmmdjapam/',
    ],

    'map' => [
        'embed_url' => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1650.9125907387465!2d107.27718139939036!3d-6.3373251644207285!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699d75c1d8bc83%3A0xc1e0e759abe6db8d!2sLancar%20Barokah!5e0!3m2!1sen!2sid!4v1758305015861!5m2!1sen!2sid',
        'link_url' => 'https://www.google.com/maps/search/?api=1&query=-6.3373251644207285,107.27718139939036',
    ],

    'cars_per_page' => 12,

    // Kartu mobil tampil sampai ~680 px di layar retina, halaman detail sampai ~1260 px.
    // Foto di bawah batas minimum ditolak saat upload dan ditandai di admin.
    'photo' => [
        'min_width' => 800,
        'min_height' => 600,
        'recommended_width' => 1200,
    ],
];
