# Portal Web Company Profile & CMS — Nusantara Digital Solution (NDS)

Aplikasi web _Full-Stack_ berbasis **Laravel 11/12** yang dikembangkan sebagai studi kasus Ujian Akhir Semester (UAS) mata kuliah **Praktikum Rekayasa Web**. Sistem ini mencakup halaman depan publik (_Front-Facing_) yang dinamis dan panel manajemen konten (_Back-Office CMS_) yang aman.

---

## 🚀 Fitur Utama Sistem

1. **Frontend Publik Responsif:** Landing page korporat, katalog portofolio ber-filter kategori, pencarian proyek, halaman detail berbasis slug SEO, serta formulir kontak aman anti-CSRF.
2. **Autentikasi Administrator Aman:** Sistem login terenkripsi Bcrypt, pencegahan _Session Fixation_, dan proteksi _Route Middleware_.
3. **Back-Office CMS Lengkap:**
   - Manajemen Layanan (_Services CRUD_).
   - Manajemen Portofolio Proyek berelasi kategori (_Portfolios CRUD_).
   - Kotak Masuk Pesan Masuk (_Inquiries Inbox_) dengan status baca otomatis.
   - Panel Pengaturan Global Situs (_Dynamic Company Settings_).
4. **Hardening Keamanan:** HTTP Security Headers Middleware (`X-Frame-Options`, `X-Content-Type-Options`) dan perlindungan _Stored XSS_.

---

## ⚙️ Panduan Instalasi & Setup Lokal (Local Development)

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal Anda:

1. **Clone Repositori:**

   ```bash
   git clone https://github.com/fanisyarahmadani-alt/nds-company-profile.git
   cd nds-company-profile
   ```

2. **Install Dependensi PHP & JavaScript:**

   ```bash
   composer install
   npm install && npm run build
   ```

3. **Salin File Konfigurasi Environment:**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database:**

   Buat database MySQL kosong bernama `db_nds_profile`, lalu sesuaikan parameter `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di dalam file `.env`.

5. **Jalankan Migrasi & Database Seeder:**

   Perintah ini akan membangun seluruh tabel sekaligus menyuntikkan data awal perusahaan dan akun Super Admin:

   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Hubungkan Storage Publik:**

   ```bash
   php artisan storage:link
   ```

7. **Jalankan Server Lokal:**

   ```bash
   php artisan serve
   ```

   Akses aplikasi di browser melalui URL: `http://localhost:8000`

---

## 🔑 Kredensial Default Administrator

- **Email:** `admin@nusantaradigital.co.id`
- **Password:** `AdminNDS2026!`
- **URL Login Admin:** `http://localhost:8000/login`

---

Dikembangkan oleh [Fanysha Audya Rahmadani / 062440833220] — Politeknik Negeri Sriwijaya\*
