<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AdminNotification;
use App\Models\ConsultationMessage;
use App\Models\EduApplicant;
use App\Models\EduStep;
use App\Models\HomeAboutContent;
use App\Models\HomeAboutOffering;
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
            'cta_banner_subtitle' => 'Diskusikan kebutuhan IT Anda bersama tim Natusi melalui formulir kontak.',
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

        $defaultAboutOfferings = [
            [
                'icon' => 'web',
                'title_id' => 'Web Development',
                'title_en' => 'Web Development',
                'desc_id' => 'Kembangkan bisnis Anda secara tepat dengan konten yang sesuai dengan profil perusahaan Anda.',
                'desc_en' => 'Grow your business effectively with web content tailored to your company profile.',
            ],
            [
                'icon' => 'mobile',
                'title_id' => 'Mobile Apps',
                'title_en' => 'Mobile Apps',
                'desc_id' => 'Jangkau pelanggan dengan layanan bisnis Anda langsung dari smartphone mereka.',
                'desc_en' => 'Reach customers directly with your business services right from their smartphones.',
            ],
            [
                'icon' => 'optimization',
                'title_id' => 'Optimization',
                'title_en' => 'Optimization',
                'desc_id' => 'Optimalkan pemasaran produk Anda dengan teknologi dan pengalaman kami hingga jangkauan yang tidak terbayangkan oleh Anda.',
                'desc_en' => 'Optimize your product marketing with our technology and expertise to reach wider audiences.',
            ],
            [
                'icon' => 'hardware',
                'title_id' => 'Hardware',
                'title_en' => 'Hardware',
                'desc_id' => 'Kami menyediakan layanan pengadaan hardware untuk kebutuhan bisnis Anda dengan harga yang kompetitif dengan dukungan rekanan kami.',
                'desc_en' => 'We provide hardware procurement for your business needs at competitive prices backed by our trusted partners.',
            ],
        ];

        foreach (['ID', 'EN'] as $lang) {
            if (! HomeAboutOffering::where('lang', $lang)->exists()) {
                foreach ($defaultAboutOfferings as $order => $offering) {
                    HomeAboutOffering::create([
                        'lang' => $lang,
                        'sort_order' => $order,
                        'icon' => $offering['icon'],
                        'title' => $offering[$lang === 'ID' ? 'title_id' : 'title_en'],
                        'description' => $offering[$lang === 'ID' ? 'desc_id' : 'desc_en'],
                    ]);
                }
            }
        }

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

        // 6. Dokumen legalitas hanya ditambahkan admin bersama file aslinya.

        // 7. Edukasi (Pelamar & 4 Tahap Kurikulum)
        // Pendaftar hanya dimasukkan melalui formulir edukasi atau panel admin.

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
        // Lowongan hanya ditambahkan admin berdasarkan kebutuhan rekrutmen aktual.

        // 9. Pesan & Konsultasi
        // Pesan konsultasi sengaja tidak diisi data contoh.
        // Data muncul ketika pengunjung mengirim formulir kontak.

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
        // Aktivitas dan notifikasi dibuat dari tindakan admin nyata,
        // bukan dari data seeder contoh.
    }
}
