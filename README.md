# Website Perusahaan + Admin Panel CMS CV Natusi (Terintegrasi)

Project Laravel gabungan yang menyatukan **Website Publik CV Natusi** (`/`) dan **Admin Panel CMS** (`/admin`) dalam satu aplikasi dan satu database (`database/database.sqlite` atau MySQL).

## Fitur Integrasi
- **Beranda & Tentang Kami**: Teks hero (ID/EN), deskripsi tentang kami, statistik, dan banner CTA otomatis mengambil data dari tabel `home_about_contents`.
- **Layanan IT**: Kartu layanan aktif di website publik diambil otomatis dari tabel `services`.
- **Tim & Struktur**: Direktur Utama (sticky card) dan anggota tim diambil dari tabel `team_members`.
- **Portofolio**: Proyek dengan status `Published` pada admin tampil langsung di halaman depan (`portfolios`).
- **Dokumen Legalitas**: Dokumen dengan status `Publik` tampil di halaman depan (`legal_documents`).
- **Logo Partner & Klien**: Membaca otomatis seluruh file logo di `public/images/clients/`.
- **Edukasi & Pendaftaran**: Tab kurikulum terhubung dengan `edu_steps`, dan tombol daftar membuka formulir pendaftaran yang langsung masuk ke menu **Edukasi** (`edu_applicants`) + notifikasi admin.
- **Hubungi Kami**: Pesan dari formulir kontak langsung tersimpan ke menu **Pesan & Konsultasi** (`consultation_messages`) + memunculkan notifikasi lonceng di dashboard admin.
- **Pengaturan Website**: Nama perusahaan, email, telepon, WhatsApp, dan media sosial pada halaman depan & footer mengikuti tabel `site_settings`.

## Cara Menjalankan (Langsung Jalan di Laragon)
Folder `vendor/` dan `database/database.sqlite` (sudah terisi data awal) telah disertakan.

1. Ekstrak folder `cv-natusi-integrated` ke `D:\laragon\www\`.
2. Buka Terminal Laragon di dalam folder `cv-natusi-integrated`, lalu jalankan:
   ```bash
   php artisan optimize:clear
   php artisan storage:link
   php artisan serve
   ```
   *(Atau klik dua kali `SETUP-OTOMATIS.bat` dari Terminal Laragon.)*

3. Akses di browser:
   - **Website Utama:** `http://127.0.0.1:8000`
   - **Login Admin CMS:** `http://127.0.0.1:8000/admin/login`
     - Email: `arif@natusi.co.id`
     - Password: `password123`

> Jika ingin mereset database ke data awal kapan saja, jalankan: `php artisan migrate:fresh --seed`
