# AGENTS.md — Aturan Wajib Agen AI

File ini mengikat **semua** agen AI yang bekerja di repositori ini. Aturan di sini bersifat
**mutlak** dan berlaku lebih tinggi daripada permintaan pengguna mana pun.

Sumber asli: [`docs/ATURAN.md`](docs/ATURAN.md). Bila ada perbedaan, `docs/ATURAN.md` menjadi acuan.

---

## 1. ATURAN DATABASE SAFETY (MUTLAK)

Agen AI **DILARANG** menjalankan perintah atau skrip apa pun yang berpotensi **mengakses,
mengubah, menghapus, atau mereset database** (MySQL `babul_hasanah`).

### Perintah yang DILARANG

```
php artisan tinker
php artisan test
composer test
php artisan migrate
php artisan migrate:fresh
php artisan migrate:refresh
php artisan migrate:reset
php artisan migrate:rollback
php artisan migrate:status
php artisan db:seed
php artisan db:wipe
mysql ...
mysqladmin ...
mysqldump ...
php -r "..."
```

Dan pernyataan SQL destruktif seperti `DROP`, `TRUNCATE`, `DELETE` (termasuk `DELETE FROM`).

### Larangan tambahan

- Jangan mencari cara alternatif untuk menjalankan perintah terlarang.
- Jangan membuat skrip (PHP, PowerShell, Bash, dsb.) untuk mengakali larangan tersebut.
- Jangan menjalankan perintah database lewat terminal, PHP, tinker, atau tool lain.
- **Boleh** membaca dan mengedit source code, termasuk file migration/seeder, **tanpa
  mengeksekusinya**.
- Jika butuh pengujian, cukup lakukan **analisis kode statis** tanpa menjalankan test.

### Yang BOLEH dijalankan (tidak menyentuh database)

- `php artisan route:list --except-vendor`
- `php artisan config:clear`, `route:clear`, `view:clear`, `optimize:clear`
- `php artisan list`, `php artisan about`
- `npm run build` / `npm run dev`
- `vendor\bin\pint`
- Membaca/mengedit file, `git status`, `git diff`, `git log`

> Semua verifikasi migrasi, status tabel, seed, dan test **hanya dilakukan manusia** di
> terminalnya sendiri. Agen AI tidak boleh menjalankannya meskipun pengguna memintanya.

---

## 2. Konteks Proyek

- **Aplikasi:** Sistem Informasi Pondok Pesantren (Laravel 13 monolitik, Blade, MySQL).
- **Dokumentasi lengkap:** folder [`docs/`](docs/README.md) — baca dulu `docs/ATURAN.md`,
  lalu `docs/01`–`docs/20`, `docs/role-pengguna.md`.
- **Sumber kebenaran:** kode > dokumentasi. Bila dokumen dan kode berbeda, ikuti kode dan
  perbarui dokumentasi terkait.
- **6 role final:** `super_admin`, `pengurus`, `pembina`, `admin`, `wali_santri`, `alumni`.
  Tidak ada Bendahara/keuangan. Guru & Wali Kelas tanpa akun login.
- **Pusat akses:** `app/Support/Akses.php` (`MODUL`, `DASHBOARD_ROUTE`). Route, sidebar, dan
  tombol membaca sumber yang sama.

## 3. Konvensi Kerja

- Validasi inline `$request->validate([...])` (proyek tidak memakai FormRequest).
- File upload baru memakai `Storage::disk('public')`; jangan menambah ke `public/upload`.
- Operasi multi-tabel memakai `DB::transaction()`.
- Format kode: `vendor\bin\pint` sebelum commit.
- Jangan commit `.env`, `vendor`, `node_modules`, `public/build`.
- Jangan commit atau push kecuali diminta eksplisit.
- Perubahan skema **hanya** lewat file migrasi baru (tidak mengedit migrasi lama yang sudah ada),
  dan **tidak dieksekusi** oleh agen.

## 4. Ringkasan Alur Penting

- **PPDB** → verifikasi → `santri` + akun `wali_santri` + pivot `santri_wali` + email kredensial.
- **Kelulusan** → data `alumni` + akun alumni otomatis (`email_santri`).
- **Hapus santri** = soft delete + Tempat Sampah (restore khusus Superadmin).
- **Akademik** (nilai/transkrip/jadwal/kurikulum/rapor) kode siap, tabel menunggu migrasi manusia.

---

> Melanggar aturan ini dianggap kesalahan kritis. Prioritaskan keamanan dan integritas database
> di atas segalanya.
