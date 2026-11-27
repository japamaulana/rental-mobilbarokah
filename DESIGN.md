# DESIGN.md: Barokah Warna-Warni

Versi 3 (2026-11-27). Pemilik memberi referensi desain website rental mobil lain dan memilih warna biru menggantikan hijau versi 1. Referensi dipakai sebagai arah gaya (warna, bentuk kartu, susunan section), bukan untuk ditiru: logo, foto, teks, dan klaimnya tidak diambil. Semua isi berasal dari data bisnis sendiri.

## Identitas

- **Nama brand:** Barokah Warna-Warni, dengan keterangan "Rental Mobil" di header dan footer. Mengikuti brosur resmi. Sama persis di semua tempat (diatur di `config/rental.php`).
- **Pengguna:** warga Karawang dan sekitarnya yang butuh mobil harian, kebanyakan dari ponsel, memesan lewat WhatsApp.
- **Kepribadian:** tenang dan bisa dipercaya, dengan satu warna hangat untuk aksi.
- **Nada tulisan:** bahasa Indonesia sehari-hari, kalimat pendek, fakta dulu. Tanpa "terbaik", "terpercaya", "solusi".

## Palet

Versi 3: biru dibuat lebih biru dan aksen digeser ke jingga-bata, supaya warna situs ini tidak identik dengan referensi. Semua pasangan dicek dengan `antislop-human/contrast-check.py`.

| Token | Nilai | Dipakai untuk |
|---|---|---|
| `brand-950` | `#0e3346` | Header, footer, bagian syarat, panel atas halaman detail, ujung atas gradien hero |
| `brand-700` | `#1d6383` | Tombol aksi biasa (`btn-brand`), tautan, chip, ujung bawah gradien hero. Putih di atasnya 6,6:1 |
| `brand-200` | `#b9d9ea` | Teks pendukung, hanya di atas `brand-950` (9:1) |
| `brand-100` | `#dcebf3` | Latar banner ajakan |
| `brand-50` | `#eef5f9` | Chip, kolom form, latar langkah sewa |
| `accent-600` | `#c2410c` | **Aksen tunggal:** satu aksi utama per layar (pesan di hero, kirim form cek, banner, bilah ponsel, pesan di halaman detail). Putih di atasnya 5,2:1 |
| `ink` | `#122b38` | Teks utama |
| `muted` | `#4b6372` | Teks pendukung (6:1 di paper, 5,2:1 di `brand-100`) |
| `paper` | `#f6f9fb` | Latar halaman |
| `field` | `#6f8794` | Garis tepi input dan bintang rating kosong (non-teks, 3,4:1) |

**Gradien (R-01, alasan tertulis):** hanya di hero, `brand-950 → brand-700`. Hero adalah titik fokus halaman dan menyambung ke kartu "Cek mobil kosong" yang menumpuk di atasnya. Teks putih di ujung terang tetap 6,6:1. Permukaan biru lain (syarat, footer, panel detail) memakai warna polos, dan kartu armada memakai latar putih.

**Aksen:** jingga hanya untuk aksi yang paling diharapkan di layar itu. Tombol WhatsApp di header memakai garis putih, kartu armada memakai biru (`btn-brand`), footer dan bagian syarat memakai tombol putih.

## Tipografi

**Outfit** (400, 500, 600, 700) untuk judul dan isi. Geometris dan bulat, terasa ramah sekaligus rapi, dan tetap terbaca di ukuran kecil. Dipilih karena pemilik menyukai karakter huruf di referensi. Di-host sendiri lewat `@fontsource`.

## Motif identitas: jendela foto

Foto mobil selalu tampil di dalam "jendela" putih membulat dengan bingkai: putih bergaris di kartu armada, putih di atas biru gelap di hero dan halaman detail. Harga ditulis besar dan tebal dengan satuan "/hari" yang kecil.

## Bentuk

- Radius: 24px untuk kartu dan banner, 16px untuk jendela foto, 12px untuk tombol dan input. Chip (tag transmisi, tahun, fakta) berbentuk pil, hanya untuk label pendek.
- Bayangan: hanya di kartu "Cek mobil kosong" yang menumpuk di atas hero, dan bilah WhatsApp bawah di ponsel. Kartu armada memakai garis tipis yang menjadi biru muda saat disentuh kursor.
- Ikon: Bootstrap Icons, hanya bila memperjelas isi.
- Tombol: huruf biasa tanpa panah.

## Tema

Terang, dengan header dan footer biru gelap. Tidak ada toggle mode gelap.

## Dial

`Dial: ENERGY 2 / RHYTHM 3 / MOTION 1`

- **ENERGY 2:** hero biru penuh dengan judul besar, aksen jingga hanya di aksi utama.
- **RHYTHM 3:** section berganti komposisi: hero dengan kartu menumpuk, grid kartu putih, langkah bernomor di latar putih, syarat di latar biru gelap polos, tentang dan peta berdampingan, banner ajakan, footer berkolom.
- **MOTION 1:** hanya transisi hover dan fokus. Mati di `prefers-reduced-motion`.

## Struktur halaman

1. Header biru gelap: nama brand, Armada, Cara sewa, Syarat, Lokasi, tombol WhatsApp.
2. Hero: judul dengan harga termurah dari data asli, foto armada asli, tombol pesan.
3. Kartu "Cek mobil kosong" yang menumpuk di bawah hero: pilih mobil dan tanggal, lalu pesan dibuka di WhatsApp dengan pesan yang sudah terisi.
4. Armada: filter dan kartu putih.
5. Cara sewa: empat langkah sesuai alur yang sebenarnya.
6. Syarat sewa di latar biru gelap polos.
7. Tentang dan lokasi dengan peta.
8. Banner ajakan pesan berlatar biru muda (kontras dengan footer gelap di bawahnya).
9. Footer: kontak, daftar armada, alamat.

## Ponsel

- Tombol menu berlabel "Menu", bukan hanya ikon.
- Bilah WhatsApp tetap di bawah layar baru muncul setelah tombol pesan di hero lewat, dan memperhitungkan safe area.
- Filter harga dan tahun dilipat ("Filter harga & tahun"), filter nama dan transmisi tetap terlihat.
- Tiga keadaan lebar: satu kolom (ponsel), dua kolom kartu mulai 640 px, tiga kolom dan navigasi penuh mulai 1024 px.
