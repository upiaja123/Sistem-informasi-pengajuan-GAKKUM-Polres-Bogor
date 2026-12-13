# Sistem Pengajuan & Penerbitan Surat Keterangan Tidak Terdaftar Register Kecelakaan Lalu Lintas

**Unit Gakkum, Satuan Lalu Lintas, Polres Bogor**

Aplikasi layanan resmi pengajuan dan penerbitan *Surat Keterangan Tidak Terdaftar Register Kecelakaan Lalu Lintas* sebagai syarat pengurusan STNK pengganti di SAMSAT setelah STNK hilang.

---

## 1. Teknologi

- **Framework:** Laravel 12, PHP 8.2+
- **Database:** MySQL 8 (SQLite `:memory:` khusus untuk automated test)
- **Antarmuka:** Blade + Tailwind CSS (mobile-first)
- **PDF & QR:** `barryvdh/laravel-dompdf` (`isRemoteEnabled = false`) di balik antarmuka `App\Contracts\LetterRenderer`, serta `chillerlan/php-qrcode` (generasi QR lokal tanpa panggilan API eksternal)
- **Queue:** Database queue (`QUEUE_CONNECTION=database`)
- **Penyimpanan:** Disk `private` (`storage/app/private`, `serve => false`). Disk `public` tidak pernah digunakan untuk berkas pribadi, gambar tanda tangan, maupun PDF surat.
- **Testing:** Pest PHP (`pestphp/pest`)

---

## 2. Instalasi & Konfigurasi

1. **Instal dependensi:**
   ```bash
   composer install
   npm install && npm run build
   ```
2. **Konfigurasi `.env`:**
   Salin `.env.example` ke `.env`, atur koneksi MySQL 8, lalu jalankan:
   ```bash
   php artisan key:generate
   ```
   Pastikan pengaturan keamanan aktif:
   - `SESSION_ENCRYPT=true`
   - `HASH_DRIVER=argon2id`
   - `LETTER_SEQUENCE_START=974` (sehingga surat pertama mendapat nomor `975`)
   - `APP_DEBUG=false` pada lingkungan produksi
3. **Migrasi database:**
   ```bash
   php artisan migrate
   ```
4. **Buat akun admin pertama (hanya via CLI server):**
   Tidak ada seeder kredensial default dan tidak ada halaman pendaftaran admin publik.
   ```bash
   php artisan admin:create
   ```
   Pada login pertama, admin wajib mengaktifkan autentikasi dua faktor (TOTP 2FA).
5. **Jalankan queue worker & scheduler (produksi):**
   ```bash
   php artisan queue:work --queue=default
   php artisan schedule:work
   ```

---

## 3. Peran & Akses (RBAC)

1. **`admin`** (Unit Gakkum):
   - Mengelola akun pemohon (buat, nonaktifkan/aktifkan, buka kunci; tidak dapat menonaktifkan diri sendiri atau admin aktif terakhir).
   - Memverifikasi berkas pengajuan dan meminta perbaikan (`perbaikan_berkas`).
   - Mencatat hasil pemeriksaan register kecelakaan manual (`pemeriksaan_register`) beserta bukti opsional.
   - Mengisi formulir penerbitan surat manual, pratinjau nomor tanpa mengunci counter, mengonfirmasi temuan duplikat dengan alasan, dan menerbitkan surat resmi.
   - Mengelola profil penandatangan dan gambar tanda tangan (hanya 1 profil aktif pada satu waktu; profil lama tersimpan sebagai arsip).
   - Mencabut surat terbit dengan alasan wajib.
   - Melihat `audit_log` dan mengunduh dokumen/surat.
2. **`pemohon`** (Warga):
   - Mendaftar mandiri (email terverifikasi, kata sandi min. 12 karakter, persetujuan UU 27/2022) atau dibuatkan akun oleh admin.
   - Mengajukan permohonan dan mengubahnya selama status `diajukan` atau `perbaikan_berkas`.
   - Mengunggah 4 dokumen wajib (`surat_tidak_terdaftar_tilang`, `foto_bpkb`, `foto_ktp`, `foto_kk`).
   - Melihat status, catatan perbaikan, dan mengunduh surat terbit miliknya sendiri.

---

## 4. Alur Kerja (State Machine)

Seluruh transisi ditegakkan oleh satu service class (`App\Services\PengajuanWorkflowService`) dan dicatat ke `audit_log`:

```
diajukan
  ├─(admin, alasan wajib)──▶ perbaikan_berkas ──(pemohon ajukan ulang)──▶ diajukan
  └─(admin, 4 berkas lengkap)──▶ dalam_verifikasi
                                   ├─(register terdaftar + bukti)──▶ ditolak [akhir]
                                   └─(register tidak terdaftar)──▶ siap_terbit
                                                                     └─(admin terbitkan)──▶ diterbitkan
                                                                                              └─(admin, alasan wajib)──▶ dicabut [akhir]
```

---

## 5. Keamanan (OWASP Top 10:2025 & UU No. 27 Tahun 2022)

- **A01 Broken Access Control:** Policy pada setiap model (`PengajuanPolicy`, `BerkasPolicy`, `SuratPolicy`, `UserPolicy`, `PenandatanganPolicy`, `AuditLogPolicy`), query pemohon dibatasi `user_id`, dan seluruh rute admin dilindungi `auth`, `active`, `2fa`, `admin.idle`, `role:admin`.
- **A02 Security Misconfiguration:** `SecurityHeadersMiddleware` menyematkan `Content-Security-Policy`, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, dan `Strict-Transport-Security`.
- **A04 Cryptographic Failures:** Kata sandi di-hash dengan Argon2id; NIK dienkripsi (`encrypted` cast) dan diindeks via HMAC-SHA256 (`nik_hash`); `qr_token` acak 256-bit; SHA-256 pada seluruh berkas dan PDF surat.
- **A05 Injection:** Parameter binding Eloquent, Blade escaping `{{ }}`, `isRemoteEnabled = false` pada Dompdf.
- **A07 Authentication Failures:** Kata sandi min. 12 karakter + `Password::uncompromised()`; rate limit per akun & IP; penguncian sementara; regenerasi session ID; idle timeout admin 15 menit; TOTP 2FA wajib untuk admin; reset kata sandi 60 menit menghentikan seluruh sesi aktif.
- **A08 Integrity:** Validasi ekstensi, tipe MIME asli dari isi (`finfo`), batas 5 MB, nama file UUID, penyimpanan di disk `private`, unduhan dengan `Content-Disposition: attachment`.
- **A09 Logging:** `AuditLogger` mencatat peristiwa keamanan dan alur kerja tanpa pernah mencatat kata sandi, NIK plaintext, atau isi dokumen.
- **Retensi & UU 27/2022:** `PurgeExpiredApplicantDocumentsJob` menghapus berkas pemohon dari disk `private` setelah 365 hari sejak surat terbit sambil mempertahankan catatan surat dan `audit_log`.

---

## 6. Menjalankan Tes & Audit

```bash
php artisan test
composer audit
npm audit
```

---

## TODO / Hal Terbuka untuk Konfirmasi

- [ ] **Ketersediaan ClamAV:** Saat ini `MALWARE_SCANNER=basic` menggunakan `BasicMagicBytesScanner` (validasi magic bytes biner & deteksi tag skrip berbahaya). Jika `clamdscan` / ClamAV tersedia di server produksi, set `MALWARE_SCANNER=clamav` dan `CLAMAV_BINARY` di `.env`.
- [ ] **Redaksi Pesan Peringatan Duplikat:** Konfirmasikan redaksi final pesan peringatan duplikat pada `App\Services\DuplicateDetectionService` dengan pimpinan Unit Gakkum Satlantas Polres Bogor.
- [ ] **Logo Resmi Tambahan & Kontak Layanan:** Logo Polri resmi telah ditempatkan di `public/images/logo/polri.png`. Konfirmasikan jika logo Korlantas dan logo Polres Bogor terpisah serta jam operasional & kontak resmi akan ditambahkan.

---

## 7. Panduan Desain & Antarmuka (UI/UX)

- **Tipografi:** Menggunakan `"Arial Black", Arial, sans-serif` untuk seluruh antarmuka dengan skala `H1 32px`, `H2 24px`, `H3 20px`, `body 16px` (`line-height: 1.6`), dan `caption 13px` (minimal `12px`).
- **Palet Warna (WCAG 2.2 AA >= 4.5:1):**
  - Primer Navy: `#0B1F3A`
  - Aksen Emas: `#C9A227`
  - Latar: `#F5F7FA` | Permukaan: `#FFFFFF`
  - Teks Utama: `#1A1A1A` | Teks Sekunder: `#5B6470` | Garis: `#E5E7EB`
  - Status: Sukses `#137333`, Peringatan `#B54708`, Bahaya `#B42318`, Info `#1D4ED8` (selalu disertai teks eksplisit, tidak hanya warna).
- **Komponen Blade (`resources/views/components/`):** `logo`, `button` (tinggi min. 44px), `input`, `select`, `file-upload`, `status-badge`, `data-table` (tabel di desktop, kartu di mobile), `confirm-modal`, `toast`, `banner`, `breadcrumb`, `pagination`, `empty-state`, `stepper`, dan `timeline`.
- **Aturan Emoji:** Dilarang menggunakan emoji di mana pun dalam kode, antarmuka, pesan sistem, data contoh, maupun dokumentasi.
- **Style Guide Lokal:** Tersedia pada rute `/style-guide` khusus saat `APP_ENV=local`.
