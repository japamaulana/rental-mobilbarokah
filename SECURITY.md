# Security Configuration Guide

## Overview
This document outlines the security measures implemented in the Barokah Warna-Warni (rental mobil) application.

## Implemented Security Measures

Setiap poin di bawah ini dicek oleh feature test di `tests/Feature`.

### 1. Rate Limiting
Didefinisikan di `AppServiceProvider` dan diatur lewat `config/security.php`:
- **Admin login (POST)**: 5 percobaan per menit per kombinasi username+IP, dan 20 per menit per IP. Membuka halaman login tidak mengurangi kuota.
- **Review**: 5 kiriman per menit per IP.
- **Pencarian AJAX**: 30 permintaan per menit per IP.

Belum ada rate limit global untuk seluruh halaman web.

### 2. Input Validation & Sanitization
- Semua form divalidasi di controller: transmisi dari allowlist, tahun 1980 sampai tahun depan, harga 1 sampai 100 juta, panjang teks maksimal.
- Nama dan komentar review dibersihkan dengan `strip_tags`. Nama boleh berisi huruf Unicode, spasi, titik, tanda hubung, dan apostrof.
- Middleware `sanitize` (strip tag + karakter kontrol) hanya dipasang di route admin yang sudah login, dan tidak dipasang di route login supaya password tidak berubah.
- Filter katalog yang tidak valid diabaikan, dan karakter wildcard `%`/`_` di kolom pencarian di-escape.
- Semua output Blade memakai `{{ }}` (ter-escape). JavaScript pencarian meng-escape data sebelum memasukkannya ke `innerHTML`.

### 3. Security Headers
Middleware `SecurityHeaders` aktif untuk semua route web:
- `X-Frame-Options: SAMEORIGIN` dan `frame-ancestors 'self'`
- `X-Content-Type-Options: nosniff`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: geolocation=(), microphone=(), camera=()`
- `Strict-Transport-Security` (hanya untuk request HTTPS)
- `Content-Security-Policy`: script, style, dan font hanya dari origin sendiri (tanpa `unsafe-inline`/`unsafe-eval`, tanpa CDN, karena font Barlow dan Bootstrap Icons di-bundle Vite), iframe hanya dari Google Maps. Saat `npm run dev` aktif, origin Vite dev server dan style inline dari Vite otomatis diizinkan.

Karena CSP memblokir JavaScript inline, jangan memakai atribut seperti `onclick`/`onsubmit`. Untuk konfirmasi form, gunakan `data-confirm="..."` (ditangani `resources/js/admin.js`).

### 4. Route Protection
- Parameter ID memakai route model binding dengan `whereNumber`, dan ID yang tidak ada menghasilkan 404.
- Semua route `/admin/*`, termasuk logout, dilindungi middleware `admin` (guard `admin`).
- Proteksi CSRF aktif untuk semua request yang mengubah data.

### 5. Content Moderation
Review baru disimpan dengan `approved = false` dan tidak tampil sampai admin menyetujuinya di **Admin → Review**.

### 6. Admin Credentials
`AdminSeeder` menolak berjalan kalau `ADMIN_PASSWORD` kosong atau kurang dari 12 karakter. Tidak ada password default.

### 7. Database Security
- Query memakai Eloquent/Query Builder (parameterized).
- Tidak ada raw SQL yang menerima input pengguna.

### 8. Environment Configuration
- Debug mode disabled in production
- Environment variables stored securely
- Sensitive data excluded from version control

## Deployment Security Checklist

### Before Deployment:
- [ ] Set `APP_DEBUG=false` in production environment
- [ ] Set strong `APP_KEY` using `php artisan key:generate`
- [ ] Set `ADMIN_PASSWORD` (min. 12 karakter) sebelum `php artisan db:seed`
- [ ] Jalankan `composer audit` dan `npm audit`
- [ ] Configure proper file permissions
- [ ] Enable HTTPS
- [ ] Configure firewall rules
- [ ] Set up database backups
- [ ] Configure logging and monitoring

### After Deployment:
- [ ] Test all security headers are working
- [ ] Verify rate limiting is functioning
- [ ] Test input validation
- [ ] Monitor access logs
- [ ] Set up security alerts
- [ ] Regular security updates

## Additional Recommendations

### 1. Database Security
- Use environment-specific database credentials
- Implement database encryption for sensitive data
- Regular database backups
- Database user with limited privileges

### 2. Server Security
- Keep server updated with security patches
- Use a web application firewall (WAF)
- Implement intrusion detection system
- Regular security audits

### 3. Application Security
- Regular dependency updates
- Security scanning tools
- Code review process
- Penetration testing

### 4. Access Control
- Implement 2FA for admin access
- Regular password rotation
- Access logging and monitoring
- Role-based access control

## Monitoring & Alerts

Set up monitoring for:
- Unusual traffic patterns
- Failed login attempts
- SQL injection attempts
- XSS attempts
- CSRF failures
- Rate limit violations

## Contact
For security concerns, contact the development team immediately.

## Security Policy
This application follows security best practices and is regularly updated to address new security threats.