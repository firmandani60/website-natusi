<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AdminNotification;
use App\Models\ConsultationMessage;
use App\Models\EduApplicant;
use App\Models\EduStep;
use App\Models\HomeAboutContent;
use App\Models\JobVacancy;
use App\Models\LegalDocument;
use App\Models\MessageReply;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NatusiCmsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'arif@natusi.co.id'],
            [
                'name' => 'Arif Rahkman Hadi',
                'password' => Hash::make('password123'),
                'role' => 'Super Admin',
                'initials' => 'AR',
                'is_active' => true,
                'last_login_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'adi.kusma@natusi.co.id'],
            [
                'name' => 'Adi Kusma',
                'password' => Hash::make('password123'),
                'role' => 'Editor Konten & Portofolio',
                'initials' => 'AK',
                'is_active' => true,
                'last_login_at' => now()->subHours(2),
            ]
        );
        User::updateOrCreate(
            ['email' => 'rina@natusi.co.id'],
            [
                'name' => 'Rina Marlina',
                'password' => Hash::make('password123'),
                'role' => 'Admin Edukasi & HR',
                'initials' => 'RM',
                'is_active' => true,
                'last_login_at' => now()->subDay(),
            ]
        );

        // 2. Beranda & Tentang Kami (ID & EN)
        HomeAboutContent::updateOrCreate(['lang' => 'ID'], [
            'hero_eyebrow' => 'CV NATUSI SOLUSINDO',
            'hero_title' => 'Mengenal Solusi Bisnis Natusi',
            'hero_subtitle' => 'Optimalkan operasional bisnis Anda dengan layanan IT yang terukur dan terintegrasi. Dari pengembangan software, infrastruktur, hingga dukungan teknis, kami hadir di setiap tahap perjalanan digital Anda.',
            'hero_cta_primary' => 'Hubungi Kami',
            'hero_cta_secondary' => 'Chat WhatsApp',
            'about_badge' => 'TENTANG KAMI',
            'about_title' => 'YANG KAMI TAWARKAN',
            'about_desc' => 'Solusi teknologi yang dirancang untuk membantu bisnis Anda tumbuh, dari pengembangan aplikasi hingga pengadaan perangkat.',
            'about_years' => '6+ Tahun Pengalaman',
            'about_projects' => '85+ Proyek Tuntas',
            'about_clients' => '48+ Klien Aktif',
            'cta_banner_title' => 'Siap Digitalkan Bisnis Anda?',
            'cta_banner_subtitle' => 'Diskusikan kebutuhan IT Anda bersama tim Natusi. Konsultasi pertama gratis dengan respons cepat dalam 15 menit.',
        ]);

        HomeAboutContent::updateOrCreate(['lang' => 'EN'], [
            'hero_eyebrow' => 'CV NATUSI SOLUSINDO',
            'hero_title' => 'Discover Natusi Business Solutions',
            'hero_subtitle' => 'Optimize your business operations with measurable and integrated IT services. From software development and network infrastructure to dedicated technical support, we accompany every stage of your digital journey.',
            'hero_cta_primary' => 'Contact Us',
            'hero_cta_secondary' => 'Chat WhatsApp',
            'about_badge' => 'ABOUT US',
            'about_title' => 'WHAT WE OFFER',
            'about_desc' => 'Technology solutions designed to help your business grow, from application development to hardware procurement.',
            'about_years' => '6+ Years Experience',
            'about_projects' => '85+ Completed Projects',
            'about_clients' => '48+ Active Clients',
            'cta_banner_title' => 'Ready to Digitize Your Business?',
            'cta_banner_subtitle' => 'Discuss your IT roadmap with the Natusi team. First consultation is free with fast response within 15 minutes.',
        ]);

        // 3. Layanan IT
        if (Service::count() === 0) {
            $services = [
                [
                    'category' => 'SOFTWARE',
                    'title' => 'Pengembangan Software',
                    'description' => 'Solusi perangkat lunak kustom yang skalabel dan terintegrasi untuk mempercepat proses bisnis perusahaan.',
                    'icon' => 'code-2',
                    'items' => ['Website', 'Aplikasi Mobile', 'Sistem ERP', 'Aplikasi Custom'],
                    'is_active' => true,
                    'is_featured' => true,
                    'sort_order' => 1,
                ],
                [
                    'category' => 'INFRASTRUKTUR',
                    'title' => 'Infrastruktur & Jaringan',
                    'description' => 'Perancangan, instalasi, serta pengamanan infrastruktur IT handal dengan jaminan uptime tinggi.',
                    'icon' => 'server',
                    'items' => ['Instalasi Jaringan', 'Server & Cloud', 'CCTV', 'Keamanan Siber'],
                    'is_active' => true,
                    'is_featured' => true,
                    'sort_order' => 2,
                ],
                [
                    'category' => 'KONSULTASI',
                    'title' => 'Konsultasi & Dukungan',
                    'description' => 'Pendampingan strategis transformasi digital, pemeliharaan sistem berkala, dan pelatihan tim internal.',
                    'icon' => 'headphones',
                    'items' => ['Konsultasi IT', 'Maintenance', 'Helpdesk', 'Pelatihan'],
                    'is_active' => true,
                    'is_featured' => false,
                    'sort_order' => 3,
                ],
                [
                    'category' => 'HARDWARE',
                    'title' => 'Pengadaan Hardware',
                    'description' => 'Penyediaan perangkat keras perusahaan bergaransi resmi dengan spesifikasi sesuai kebutuhan operasional.',
                    'icon' => 'cpu',
                    'items' => ['PC & Workstation', 'Server Enterprise', 'Perangkat Jaringan', 'Garansi Resmi'],
                    'is_active' => true,
                    'is_featured' => false,
                    'sort_order' => 4,
                ],
            ];
            foreach ($services as $svc) {
                Service::create($svc);
            }
        }

        // 4. Portofolio & Klien
        if (Portfolio::count() === 0) {
            $portfolios = [
                [
                    'client' => 'Distribusi Sinar Jaya',
                    'project_title' => 'Sistem ERP & Manajemen Gudang Terpadu',
                    'category' => 'Software',
                    'year' => '2026',
                    'tech' => 'Laravel, Vue.js, PostgreSQL',
                    'is_published' => true,
                    'summary' => 'Digitalisasi pencatatan stok multi-gudang, faktur otomatis, dan tracking armada pengiriman real-time.',
                    'accent' => 'from-blue-600 to-indigo-700',
                ],
                [
                    'client' => 'Yayasan Pelita Ilmu',
                    'project_title' => 'Portal Akademik, PPDB & Pembayaran SPP Digital',
                    'category' => 'Software',
                    'year' => '2025',
                    'tech' => 'Next.js, Node.js, Virtual Account API',
                    'is_published' => true,
                    'summary' => 'Platform manajemen sekolah terintegrasi untuk 3.400 siswa beserta aplikasi mobile pemantauan orang tua.',
                    'accent' => 'from-natusi-navy to-blue-600',
                ],
                [
                    'client' => 'Agro Gemilang',
                    'project_title' => 'Aplikasi Rantai Pasok & Monitoring Hasil Panen',
                    'category' => 'Software',
                    'year' => '2026',
                    'tech' => 'Flutter, Go, Cloud Sync',
                    'is_published' => true,
                    'summary' => 'Aplikasi mobile & dashboard analitik untuk memantau kualitas panen mitra petani dan distribusi ke pabrik.',
                    'accent' => 'from-emerald-600 to-teal-700',
                ],
                [
                    'client' => 'PT Cakra Logistik Nusantara',
                    'project_title' => 'Migrasi Server Cloud & Instalasi CCTV 64 Titik',
                    'category' => 'Infrastruktur',
                    'year' => '2025',
                    'tech' => 'MikroTik, Proxmox HA, Hikvision Enterprise',
                    'is_published' => true,
                    'summary' => 'Pembangunan ruang server redundancy dengan konektivitas fiber optik dan monitoring keamanan terpusat.',
                    'accent' => 'from-slate-800 to-blue-900',
                ],
                [
                    'client' => 'RS Harapan Medika',
                    'project_title' => 'Audit Keamanan Siber & Pengadaan 40 Unit Workstation',
                    'category' => 'Hardware',
                    'year' => '2026',
                    'tech' => 'Firewall FortiGate, Dell OptiPlex Pro',
                    'is_published' => false,
                    'summary' => 'Penguatan keamanan jaringan rekam medis elektronik sekaligus peremajaan komputer unit layanan pasien.',
                    'accent' => 'from-sky-600 to-blue-800',
                ],
            ];
            foreach ($portfolios as $pf) {
                Portfolio::create($pf);
            }
        }

        // 5. Tim & Struktur
        if (TeamMember::count() === 0) {
            $team = [
                ['name' => 'Arif Rahkman Hadi', 'role' => 'Direktur Utama', 'division' => 'Manajemen', 'initials' => 'NR', 'email' => 'arif@natusi.co.id', 'sort_order' => 1],
                ['name' => 'Adi Kusma', 'role' => 'UI/UX Designer', 'division' => 'Desain Produk', 'initials' => 'AK', 'email' => 'adi.kusma@natusi.co.id', 'sort_order' => 2],
                ['name' => 'Kurnia Pratama', 'role' => 'UI/UX Designer', 'division' => 'Desain Produk', 'initials' => 'KP', 'email' => 'kurnia@natusi.co.id', 'sort_order' => 3],
                ['name' => 'Budi Santoso', 'role' => 'Senior Programmer', 'division' => 'Engineering', 'initials' => 'BS', 'email' => 'budi@natusi.co.id', 'sort_order' => 4],
                ['name' => 'Rina Marlina', 'role' => 'Lead Programmer & Mentor', 'division' => 'Engineering', 'initials' => 'RM', 'email' => 'rina@natusi.co.id', 'sort_order' => 5],
                ['name' => 'Fajar Nugroho', 'role' => 'Network & Cloud Engineer', 'division' => 'Infrastruktur', 'initials' => 'FN', 'email' => 'fajar@natusi.co.id', 'sort_order' => 6],
                ['name' => 'Silvia Anggraini', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'SA', 'email' => 'silvia@natusi.co.id', 'sort_order' => 7],
                ['name' => 'Umar Cahyono', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'UC', 'email' => 'umar@natusi.co.id', 'sort_order' => 8],
                ['name' => 'Hendra Budi', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'HB', 'email' => 'hendra@natusi.co.id', 'sort_order' => 9],
                ['name' => 'Maulana Luthfi', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'ML', 'email' => 'maulana@natusi.co.id', 'sort_order' => 10],
                ['name' => 'Kurnia Darmawan', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'KD', 'email' => 'kurnia.d@natusi.co.id', 'sort_order' => 11],
                ['name' => 'Taufik Mahendra', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'TM', 'email' => 'taufik@natusi.co.id', 'sort_order' => 12],
                ['name' => 'Pratama Gunawan', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'PG', 'email' => 'pratama@natusi.co.id', 'sort_order' => 13],
                ['name' => 'Agung Kurniawan', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'AG', 'email' => 'agung@natusi.co.id', 'sort_order' => 14],
                ['name' => 'Teguh Budiman', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'TB', 'email' => 'teguh@natusi.co.id', 'sort_order' => 15],
                ['name' => 'Eko Prasetyo', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'EP', 'email' => 'eko@natusi.co.id', 'sort_order' => 16],
                ['name' => 'Dian Saputra', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'DS', 'email' => 'dian@natusi.co.id', 'sort_order' => 17],
                ['name' => 'Yoga Pratama', 'role' => 'Programmer', 'division' => 'Engineering', 'initials' => 'YP', 'email' => 'yoga@natusi.co.id', 'sort_order' => 18],
                ['name' => 'Putri Salsabila', 'role' => 'UI/UX Designer', 'division' => 'Desain Produk', 'initials' => 'PS', 'email' => 'putri@natusi.co.id', 'sort_order' => 19],
            ];
            foreach ($team as $member) {
                TeamMember::create($member);
            }
        }

        // 6. Dokumen Legalitas
        if (LegalDocument::count() === 0) {
            $docs = [
                [
                    'title' => 'Akta Pendirian',
                    'authority' => 'Notaris RI',
                    'number' => 'No. 18 Tanggal 12 Maret 2021',
                    'detail' => 'No. 18 Tanggal 12 Maret 2021 Notaris Rekso, S.H., M.Kn.',
                    'issued_date' => '12 Maret 2021',
                    'file_size' => '2.4 MB • PDF',
                    'is_verified' => true,
                    'is_public' => true,
                    'stamp_color' => 'blue',
                ],
                [
                    'title' => 'SK Kemenkumham',
                    'authority' => 'Kemenkumham',
                    'number' => 'AHU-0021948.AH.01.14.Tahun 2021',
                    'detail' => 'Surat Keterangan Terdaftar Sistem Administrasi Badan Usaha Kemenkumham RI.',
                    'issued_date' => '19 Maret 2021',
                    'file_size' => '1.8 MB • PDF',
                    'is_verified' => true,
                    'is_public' => true,
                    'stamp_color' => 'indigo',
                ],
                [
                    'title' => 'Nomor Induk Berusaha (NIB)',
                    'authority' => 'BKPM / OSS',
                    'number' => 'NIB: 0220108920193',
                    'detail' => 'NIB: 0220108920193 (OSS Berbasis Risiko) — KBLI Aktivitas Pemrograman & Perdagangan Komputer.',
                    'issued_date' => '24 Maret 2021',
                    'file_size' => '1.5 MB • PDF',
                    'is_verified' => true,
                    'is_public' => true,
                    'stamp_color' => 'emerald',
                ],
            ];
            foreach ($docs as $doc) {
                LegalDocument::create($doc);
            }
        }

        // 7. Edukasi (Pelamar & 4 Tahap Kurikulum)
        if (EduApplicant::count() === 0) {
            $applicants = [
                ['name' => 'Dimas Pratama', 'origin' => 'Politeknik Negeri Jakarta', 'program' => 'BootCamp Fullstack', 'batch' => 'Batch 14', 'applied_date_label' => '21 Nov 2026', 'portfolio_url' => 'github.com/dimasprt', 'status' => 'Baru'],
                ['name' => 'Siti Aisyah Putri', 'origin' => 'Universitas Brawijaya', 'program' => 'Magang UI/UX Design', 'batch' => 'Periode Q4', 'applied_date_label' => '20 Nov 2026', 'portfolio_url' => 'behance.net/sitiais', 'status' => 'Wawancara'],
                ['name' => 'Raka Mahendra', 'origin' => 'SMK Telkom Malang', 'program' => 'Magang Programmer', 'batch' => 'Periode Q4', 'applied_date_label' => '19 Nov 2026', 'portfolio_url' => 'github.com/rakamhd', 'status' => 'Diterima'],
                ['name' => 'Nadia Kusuma', 'origin' => 'Institut Teknologi Sepuluh Nopember', 'program' => 'BootCamp Fullstack', 'batch' => 'Batch 14', 'applied_date_label' => '18 Nov 2026', 'portfolio_url' => 'nadiakusuma.dev', 'status' => 'Diterima'],
                ['name' => 'Hendra Wijaya', 'origin' => 'Universitas Gunadarma', 'program' => 'Magang Jaringan & Cloud', 'batch' => 'Periode Q4', 'applied_date_label' => '16 Nov 2026', 'portfolio_url' => 'linkedin.com/in/hendrawj', 'status' => 'Wawancara'],
                ['name' => 'Bagas Saputra', 'origin' => 'Umum / Career Switcher', 'program' => 'BootCamp Fullstack', 'batch' => 'Batch 14', 'applied_date_label' => '14 Nov 2026', 'portfolio_url' => 'github.com/bagasdev', 'status' => 'Ditolak'],
            ];
            foreach ($applicants as $ap) {
                EduApplicant::create($ap);
            }
        }

        if (EduStep::count() === 0) {
            $steps = [
                ['step' => '01', 'title' => 'Seleksi & Orientasi Dasar', 'duration' => 'Minggu 1 - 2', 'description' => 'Pemetaan kemampuan dasar peserta, pengenalan standar industri software house Natusi, Git workflow, dan budaya kerja tim IT.'],
                ['step' => '02', 'title' => 'Pelatihan Intensif & Mentoring', 'duration' => 'Minggu 3 - 8', 'description' => 'Pembelajaran terstruktur bersama senior engineer & UI/UX designer Natusi meliputi arsitektur web modern, API, database, hingga keamanan aplikasi.'],
                ['step' => '03', 'title' => 'Proyek Riil Klien Natusi', 'duration' => 'Minggu 9 - 14', 'description' => 'Terlibat langsung membangun studi kasus & proyek nyata dengan metode Agile Sprint, code review, serta presentasi demo profesional.'],
                ['step' => '04', 'title' => 'Sertifikasi & Penyaluran Dijamin Kerja', 'duration' => 'Minggu 15 - 16', 'description' => 'Evaluasi akhir, penerbitan sertifikat kompetensi, bedah portofolio, serta penyaluran kerja ke jaringan klien korporasi Natusi atau rekrutmen internal.'],
            ];
            foreach ($steps as $st) {
                EduStep::create($st);
            }
        }

        // 8. Karier & Lowongan
        if (JobVacancy::count() === 0) {
            $jobs = [
                ['title' => 'Fullstack Developer', 'department' => 'Engineering', 'type' => 'Full-time', 'location' => 'Hybrid • Jakarta / Remote', 'applicants_count' => 24, 'deadline' => '15 Des 2026', 'is_open' => true],
                ['title' => 'UI/UX Designer', 'department' => 'Desain Produk', 'type' => 'Full-time', 'location' => 'Onsite • Kantor Pusat', 'applicants_count' => 18, 'deadline' => '10 Des 2026', 'is_open' => true],
                ['title' => 'Network Engineer', 'department' => 'Infrastruktur', 'type' => 'Full-time', 'location' => 'Onsite & Lapangan', 'applicants_count' => 11, 'deadline' => '20 Des 2026', 'is_open' => true],
                ['title' => 'IT Support Intern', 'department' => 'Konsultasi & Dukungan', 'type' => 'Magang (6 Bulan)', 'location' => 'Onsite • Kantor Pusat', 'applicants_count' => 39, 'deadline' => '05 Des 2026', 'is_open' => true],
            ];
            foreach ($jobs as $job) {
                JobVacancy::create($job);
            }
        }

        // 9. Pesan & Konsultasi
        if (ConsultationMessage::count() === 0) {
            ConsultationMessage::create([
                'sender' => 'Hendro Susanto',
                'company' => 'PT Karya Mandiri Sejahtera',
                'email' => 'hendro@karyamandiri.co.id',
                'phone' => '+62 812-8890-4412',
                'service' => 'Sistem ERP & Aplikasi Custom',
                'source' => 'CTA "Siap Digitalkan Bisnis Anda?"',
                'status' => 'Belum Dibaca',
                'subject' => 'Permintaan Demo & Penawaran Sistem ERP Manufaktur',
                'body' => "Halo Tim Natusi,\n\nKami sedang mencari partner Software House untuk membangun sistem ERP terintegrasi yang menghubungkan bagian produksi, gudang bahan baku, dan finance di 3 cabang kami. Apakah bisa dijadwalkan sesi konsultasi gratis minggu ini? Mohon informasi estimasi pengerjaan dan dokumen legalitas perusahaan untuk keperluan vendor registration.",
            ]);

            $msg2 = ConsultationMessage::create([
                'sender' => 'dr. Melisa Anggraini',
                'company' => 'RS Harapan Medika',
                'email' => 'melisa.it@rsharapanmedika.id',
                'phone' => '+62 811-9023-7781',
                'service' => 'Infrastruktur & Jaringan',
                'source' => 'Halaman Hubungi Kami',
                'status' => 'Diproses',
                'subject' => 'Penawaran Upgrade Server, Firewall & CCTV Gedung Baru',
                'body' => "Selamat pagi CV Natusi Solusindo,\n\nKami berencana meresmikan gedung rawat inap baru bulan Februari mendatang dan membutuhkan pengadaan server lokal, penarikan jaringan LAN/Wi-Fi, serta pemasangan 32 titik CCTV. Kami lihat Natusi juga menangani pengadaan hardware bergaransi resmi. Bisa kirimkan company profile beserta jadwal survei lokasi?",
            ]);
            MessageReply::create([
                'consultation_message_id' => $msg2->id,
                'replied_by' => 'Arif Rahkman Hadi',
                'channel' => 'WhatsApp',
                'body' => 'Selamat pagi dr. Melisa, terima kasih telah menghubungi Natusi. Tim Infrastruktur kami siap melakukan survei lokasi hari Selasa pukul 10.00 WIB.',
            ]);

            ConsultationMessage::create([
                'sender' => 'Bambang Priyono',
                'company' => 'Koperasi Agro Makmur',
                'email' => 'bambang@agromakmur.org',
                'phone' => '+62 857-3310-9920',
                'service' => 'Pengembangan Software',
                'source' => 'CTA "Siap Digitalkan Bisnis Anda?"',
                'status' => 'Belum Dibaca',
                'subject' => 'Pembuatan Aplikasi Mobile Pencatatan Setoran Anggota',
                'body' => 'Selamat sore tim Natusi, kami tertarik dengan portofolio Agro Gemilang yang ada di website Anda. Kami ingin membuat aplikasi Android sederhana untuk petugas lapangan mencatat hasil panen anggota koperasi agar langsung masuk ke laporan keuangan pusat.',
            ]);

            $msg4 = ConsultationMessage::create([
                'sender' => 'Clarissa Tan',
                'company' => 'Sekolah Global Cendekia',
                'email' => 'clarissa@globalcendekia.sch.id',
                'phone' => '+62 813-4411-6022',
                'service' => 'Konsultasi & Dukungan',
                'source' => 'Halaman Hubungi Kami',
                'status' => 'Selesai',
                'subject' => 'Kontrak Maintenance Tahunan Website & Server Sekolah',
                'body' => 'Terima kasih atas proposal maintenance yang sudah dikirimkan kemarin. Pihak yayasan sudah menyetujui paket SLA 99.96% dan siap menandatangani MoU minggu depan.',
            ]);
            MessageReply::create([
                'consultation_message_id' => $msg4->id,
                'replied_by' => 'Rina Marlina',
                'channel' => 'Email',
                'body' => 'Baik Bu Clarissa, draf MoU resmi beserta lampiran legalitas CV Natusi Solusindo sudah kami kirimkan melalui email.',
            ]);
        }

        // 10. Site Settings
        $defaultSettings = [
            'company_name' => 'CV Natusi Solusindo',
            'brand_short' => 'Natusi',
            'tagline' => 'Software House & Hardware Supplier Terpercaya',
            'email' => 'contact@natusi.co.id',
            'phone' => '+62 21 5660 1234',
            'whatsapp' => '6281256601234',
            'address' => 'Jl. Teknologi Digital No. 88, Kawasan Bisnis Terpadu, Indonesia',
            'work_hours' => 'Senin - Jumat, 08:30 - 17:30 WIB',
            'social_instagram' => 'https://instagram.com/natusi.solusindo',
            'social_linkedin' => 'https://linkedin.com/company/cv-natusi-solusindo',
            'social_youtube' => 'https://youtube.com/@natusitech',
            'social_tiktok' => 'https://tiktok.com/@natusi.id',
            'default_lang' => 'ID',
            'enable_en' => '1',
        ];
        foreach ($defaultSettings as $k => $v) {
            SiteSetting::setValue($k, $v);
        }

        // 11. Activity Logs & Notifications
        if (ActivityLog::count() === 0) {
            ActivityLog::create(['user_name' => 'Arif Rahkman Hadi', 'action' => 'Memperbarui dokumen SK Kemenkumham di Arsip Terverifikasi', 'badge' => 'Legalitas']);
            ActivityLog::create(['user_name' => 'Adi Kusma', 'action' => 'Menambahkan proyek portofolio "Agro Gemilang Supply Chain"', 'badge' => 'Portofolio']);
            ActivityLog::create(['user_name' => 'Rina Marlina', 'action' => 'Mengubah status 2 pendaftar Magang ke tahap Wawancara', 'badge' => 'Edukasi']);
            ActivityLog::create(['user_name' => 'Budi Santoso', 'action' => 'Mengaktifkan layanan "Keamanan Siber" pada kategori Infrastruktur', 'badge' => 'Layanan IT']);
        }

        if (AdminNotification::count() === 0) {
            AdminNotification::create([
                'type' => 'message',
                'title' => 'Permintaan Konsultasi ERP Baru',
                'description' => 'PT Karya Mandiri Sejahtera mengirim pesan dari CTA "Siap Digitalkan Bisnis Anda?"',
                'target_route' => 'admin.messages.index',
                'is_unread' => true,
            ]);
            AdminNotification::create([
                'type' => 'education',
                'title' => 'Pendaftar BootCamp Baru',
                'description' => 'Dimas Pratama (Politeknik Negeri Jakarta) mendaftar BootCamp Fullstack.',
                'target_route' => 'admin.education.index',
                'is_unread' => true,
            ]);
            AdminNotification::create([
                'type' => 'message',
                'title' => 'Pertanyaan Pengadaan Server & CCTV',
                'description' => 'RS Harapan Medika meminta penawaran infrastruktur jaringan.',
                'target_route' => 'admin.messages.index',
                'is_unread' => true,
            ]);
            AdminNotification::create([
                'type' => 'system',
                'title' => 'Verifikasi NIB Tersinkronisasi',
                'description' => 'Dokumen legalitas NIB OSS Berbasis Risiko aktif di halaman publik.',
                'target_route' => 'admin.legal.index',
                'is_unread' => false,
            ]);
        }
    }
}
