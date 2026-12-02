# Arsitektur Natusi Admin Panel CMS

## Struktur Modul (10 Halaman Admin + Auth)
1. **Auth (`/admin/login`)** — Autentikasi session Laravel dengan guard `web`.
2. **Dashboard (`/admin/dashboard`)** — KPI, Chart.js 6 bulan & 1 tahun, log aktivitas, pesan terbaru.
3. **Beranda & Tentang Kami (`/admin/beranda-tentang`)** — Multi-bahasa ID & EN dengan Live Preview.
4. **Layanan IT (`/admin/layanan-it`)** — CRUD kartu layanan, checklist JSON, toggle tampil aktif.
5. **Portofolio & Klien (`/admin/portofolio`)** — CRUD proyek, filter kategori, mode Grid & Tabel.
6. **Tim & Struktur (`/admin/tim`)** — CRUD profil anggota tim dengan kartu avatar inisial.
7. **Dokumen Legalitas (`/admin/legalitas`)** — Upload PDF/gambar ke `storage/app/public/legal-documents`, pratinjau, toggle publik/privat, unduh file.
8. **Edukasi Magang & BootCamp (`/admin/edukasi`)** — Sub-tab pendaftar (update status instan) & editor 4 tahap kurikulum.
9. **Karier & Lowongan (`/admin/karier`)** — CRUD lowongan kerja & toggle buka/tutup.
10. **Pesan & Konsultasi (`/admin/pesan`)** — Split-view inbox, ubah status, balas cepat Email/WhatsApp.
11. **Pengaturan Website (`/admin/pengaturan`)** — Identitas perusahaan, media sosial, multi-bahasa, dan tambah akun admin.
