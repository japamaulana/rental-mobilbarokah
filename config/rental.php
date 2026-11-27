<?php

return [
    // Satu sumber untuk data bisnis yang tampil di website, supaya nama dan alamat tidak berbeda antar bagian.
    'name' => 'Rental Mobil Barokah',
    'founded_year' => 2010,
    // Sama dengan pin Google Maps di bawah (dikonfirmasi pemilik 2026-11-27).
    'address' => 'Jl. Ciherang No.189, Wadas, Telukjambe Timur, Karawang, Jawa Barat 41361',
    'address_short' => 'Telukjambe Timur, Karawang',

    // Nomor WhatsApp tujuan pemesanan, format internasional tanpa "+" (contoh: 628123456789)
    'whatsapp_number' => env('WHATSAPP_NUMBER', '628128892853'),
    'phone_display' => env('PHONE_DISPLAY', '0812-8892-853'),
    'phone_tel' => env('PHONE_TEL', '+628128892853'),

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
