# 🔗 QR Code Link Manager (QRVault)

Aplikasi web berbasis **Laravel** untuk manajemen tautan (*URL/Link Management*) yang dilengkapi dengan fitur pembuatan dan pengunduhan **QR Code** secara otomatis dalam format vektor (`SVG`), pengelompokan kategori, serta sistem isolasi akun pengguna (*Multi-User Account Isolation*).

Proyek ini disusun dan dikembangkan untuk memenuhi Tugas Akhir Mata Kuliah **Pemrograman Web 2**.

🌐 **Live Demo:** [https://qrvault.site.je](https://qrvault.site.je)

---

## 👥 Tim Pengembang

| Nama | Peran & Kontribusi Utama |
| :--- | :--- |
| **Mohamad Ilham** | Pengembangan Antarmuka (UI/UX Tailwind CSS), Implementasi CRUD, Filter Multi-Parameter & Deployment |
| **Moza Naufal Gading Ash Zaky** | Perancangan Konsep, Desain Basis Data Relasional, Arsitektur Back-End & Integrasi Library QR Code |

---

## ✨ Fitur Utama

- **Autentikasi & Isolasi Akun Pengguna:** Setiap pengguna memiliki ruang kerja (*dashboard*) privat sehingga data tautan dan kategori antar-akun tidak saling tercampur.
- **Manajemen Tautan (CRUD Lengkap):** Tambah, lihat, ubah (*edit*), dan hapus tautan dengan validasi URL serta dialog konfirmasi interaktif.
- **Generator QR Code Otomatis:** Setiap tautan yang disimpan langsung menghasilkan QR Code unik yang siap dipindai.
- **Unduh QR Code Format SVG:** Pengguna dapat mengunduh file QR Code dalam format `.svg` beresolusi tajam (*scalable*) untuk kebutuhan cetak maupun digital.
- **Manajemen Kategori & Filter Multi-Parameter:** Pengelompokan tautan berdasarkan kategori serta pencarian cepat berdasarkan kata kunci dan filter kategori secara bersamaan.
- **Antarmuka Responsif:** Tampilan dashboard berbasis kartu (*card-based layout*) yang bersih dan responsif di berbagai ukuran layar.

---

## 🛠️ Teknologi yang Digunakan

- **Back-End Framework:** Laravel 13 (PHP 8.4)
- **Front-End Styling:** Tailwind CSS & Blade Templating Engine
- **QR Code Package:** `linkxtr/laravel-qrcode`
- **Database:** MySQL
- **Hosting & Deployment:** InfinityFree

---

## 🗄️ Struktur Basis Data

Aplikasi ini menggunakan basis data relasional MySQL dengan **3 tabel utama** yang saling berelasi:

1. **`users`** — Menyimpan data kredensial dan profil pengguna terdaftar.
2. **`categories`** — Menyimpan daftar kategori tautan yang terhubung dengan masing-masing pengguna (`user_id`).
3. **`links`** — Menyimpan informasi judul, URL tujuan, data QR Code, serta relasi ke tabel `users` (`user_id`) dan `categories` (`category_id`).

---

## 🚀 Cara Menjalankan Proyek di Lokal (Localhost)

Jika ingin menjalankan proyek ini di komputer lokal menggunakan Laragon / XAMPP:

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/username-kamu/nama-repositori-kamu.git
   cd nama-repositori-kamu
   ```

2. **Install dependensi PHP dan Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi environment:**
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi database di file `.env`:**
   Sesuaikan nama database, username, dan password MySQL lokal kamu:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=proyek_qr_code
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan migrasi tabel & kompilasi aset front-end:**
   ```bash
   php artisan migrate
   npm run build
   ```

7. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## 📄 Lisensi

Proyek ini dibuat untuk keperluan akademik dan pembelajaran Mata Kuliah Pemrograman Web 2.