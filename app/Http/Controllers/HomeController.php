<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\ConsultationMessage;
use App\Models\EduApplicant;
use App\Models\EduStep;
use App\Models\HomeAboutContent;
use App\Models\JobVacancy;
use App\Models\LegalDocument;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // 1. Pengaturan Website & Konten Beranda/Tentang (ID & EN)
        $siteSettings = SiteSetting::allAsMap();
        $homeId = HomeAboutContent::where('lang', 'ID')->first();
        $homeEn = HomeAboutContent::where('lang', 'EN')->first() ?? $homeId;

        $splitStat = function (?string $text, string $fallbackVal, string $fallbackLabel): array {
            if (! $text) {
                return ['value' => $fallbackVal, 'label' => $fallbackLabel];
            }
            $parts = preg_split('/\s+/', trim($text), 2);
            return [
                'value' => $parts[0] ?? $fallbackVal,
                'label' => $parts[1] ?? $fallbackLabel,
            ];
        };

        $aboutSlides = [
            [
                'badge' => $homeId?->about_badge ?? 'TENTANG KAMI',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80',
                'paragraph_1' => $homeId?->about_desc ?? 'Sebagai Perusahaan Software House dan Hardware Supplier kami telah berkomitmen memberikan solusi teknologi terdepan.',
                'paragraph_2' => $homeId?->about_title ?? 'Kami hadir di setiap perjalanan digital Anda dengan layanan yang terukur, terintegrasi, dan siap tumbuh bersama bisnis Anda.',
                'stats' => [
                    $splitStat($homeId?->about_years, '6+', 'Tahun Pengalaman'),
                    $splitStat($homeId?->about_projects, '85+', 'Proyek Tuntas'),
                    $splitStat($homeId?->about_clients, '48+', 'Klien Aktif'),
                ],
            ],
            [
                'badge' => 'VISI & MISI',
                'image' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1000&q=80',
                'paragraph_1' => 'Menjadi mitra transformasi digital terpercaya di Indonesia yang menghadirkan inovasi perangkat lunak, infrastruktur jaringan, dan edukasi teknologi berkualitas.',
                'paragraph_2' => 'Setiap proyek dikerjakan dengan standar dokumentasi, keamanan data, dan pendampingan teknis jangka panjang.',
                'stats' => [
                    ['value' => '99.9%', 'label' => 'Uptime layanan'],
                    ['value' => '24/7',  'label' => 'Dukungan teknis'],
                    ['value' => '100%',  'label' => 'Legalitas resmi'],
                ],
            ],
        ];

                $aboutOfferings = [
            [
                'icon' => 'web',
                'title' => 'Web Development',
                'desc_id' => 'Kembangkan bisnis Anda secara tepat dengan konten yang sesuai dengan profil perusahaan Anda.',
                'desc_en' => 'Grow your business effectively with web content tailored to your company profile.',
            ],
            [
                'icon' => 'mobile',
                'title' => 'Mobile Apps',
                'desc_id' => 'Jangkau pelanggan dengan layanan bisnis Anda langsung dari smartphone mereka.',
                'desc_en' => 'Reach customers directly with your business services right from their smartphones.',
            ],
            [
                'icon' => 'optimization',
                'title' => 'Optimization',
                'desc_id' => 'Optimalkan pemasaran produk Anda dengan teknologi dan pengalaman kami hingga jangkauan yang tidak terbayangkan oleh Anda.',
                'desc_en' => 'Optimize your product marketing with our technology and expertise to reach wider audiences.',
            ],
            [
                'icon' => 'hardware',
                'title' => 'Hardware',
                'desc_id' => 'Kami menyediakan layanan pengadaan hardware untuk kebutuhan bisnis Anda dengan harga yang kompetitif dengan dukungan rekanan kami.',
                'desc_en' => 'We provide hardware procurement for your business needs at competitive prices backed by our trusted partners.',
            ],
        ];

        // 2. Layanan IT (langsung dari tabel services admin)
        $gradients = [
            ['gradient' => 'from-[#326BF0] via-[#2454D1] to-[#1A3FA6]', 'border' => 'border-white/20'],
            ['gradient' => 'from-[#2A3F63] via-[#1E3052] to-[#152340]', 'border' => 'border-white/15'],
            ['gradient' => 'from-[#16274A] via-[#0F1D3A] to-[#0A1329]', 'border' => 'border-white/10'],
        ];

        $iconMap = [
            'code-2' => 'software',
            'server' => 'cloud',
            'headphones' => 'headset',
            'cpu' => 'hardware',
            'shield' => 'cctv',
            'monitor' => 'display',
        ];

        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->values()
            ->map(function (Service $svc, int $idx) use ($gradients, $iconMap) {
                $style = $gradients[$idx % count($gradients)];
                return [
                    'tag' => strtoupper($svc->category),
                    'icon' => $iconMap[$svc->icon] ?? 'software',
                    'title' => $svc->title,
                    'description' => $svc->description,
                    'items' => is_array($svc->items) ? $svc->items : [],
                    'gradient' => $style['gradient'],
                    'border' => $style['border'],
                ];
            })
            ->all();

        $highlights = [
            [
                'title' => 'Solusi Terukur & Skalabel',
                'desc' => 'Arsitektur sistem dirancang agar siap berkembang mengikuti pertumbuhan transaksi dan pengguna.',
                'featured' => false,
            ],
            [
                'title' => 'Dukungan Teknis Penuh',
                'desc' => 'Tim engineer kami mendampingi dari tahap perencanaan, peluncuran, hingga pemeliharaan berkala.',
                'featured' => true,
            ],
            [
                'title' => 'Keamanan Data Terjamin',
                'desc' => 'Menerapkan standar keamanan aplikasi modern untuk menjaga kerahasiaan data operasional perusahaan.',
                'featured' => false,
            ],
        ];

        // 3. Tim & Struktur (langsung dari tabel team_members admin)
        $allTeam = TeamMember::where('is_active', true)->orderBy('sort_order')->get();
        $directorModel = $allTeam->first(fn ($m) => Str::contains(Str::lower($m->role), 'direktur')) ?? $allTeam->first();

        $director = $directorModel ? [
            'initials' => $directorModel->initials,
            'name' => $directorModel->name,
            'role' => $directorModel->role,
        ] : [
            'initials' => 'NR',
            'name' => 'Arif Rahkman Hadi',
            'role' => 'Direktur Utama',
        ];

        $teamMembers = $allTeam
            ->reject(fn ($m) => $directorModel && $m->id === $directorModel->id)
            ->values()
            ->map(fn (TeamMember $m) => [
                'initials' => $m->initials,
                'name' => $m->name,
                'role' => $m->role,
            ])
            ->all();

        // 4. Portofolio (hanya proyek yang dipublikasikan di admin)
        $projects = Portfolio::where('is_published', true)
            ->latest()
            ->get()
            ->map(fn (Portfolio $p) => [
                'title' => $p->project_title,
                'client' => $p->client,
                'category' => $p->category,
                'status' => 'Selesai • ' . $p->year,
                'desc' => $p->summary,
                'tech' => $p->tech,
                'banner' => $p->accent ?: 'from-blue-600 to-indigo-600',
            ])
            ->all();

        // 5. Dokumen Legalitas (hanya dokumen yang is_public = true di admin)
        $legalities = LegalDocument::where('is_public', true)
            ->get()
            ->map(fn (LegalDocument $doc) => [
                'badge' => $doc->authority,
                'title' => $doc->title,
                'number' => $doc->detail ?: $doc->number,
                'status' => $doc->is_verified ? 'Terverifikasi' : 'Aktif',
                'issued_date' => $doc->issued_date,
                'file_size' => $doc->file_size,
            ])
            ->all();

        // 6. Logo Partner & Klien dari folder public/images/clients/
        $defaultClients = [
            ['short' => 'NU',     'name' => 'Instansi Pendidikan', 'logo' => null],
            ['short' => 'MOJOKU', 'name' => 'Mojoku Delivery',     'logo' => null],
            ['short' => 'POLRI',  'name' => 'Polres Mojokerto',    'logo' => null],
            ['short' => 'JKT',    'name' => 'Jakarta Digital',     'logo' => null],
            ['short' => 'MITRA',  'name' => 'PT Mitra Utama',      'logo' => null],
            ['short' => 'PEMDA',  'name' => 'Pemkab Mojokerto',    'logo' => null],
            ['short' => 'RSUD',   'name' => 'RSUD Daerah',         'logo' => null],
            ['short' => 'BUMN',   'name' => 'Mitra BUMN',          'logo' => null],
        ];

        $clients = [];
        $clientLogoDir = public_path('images/clients');
        $allowedExt = ['png', 'jpg', 'jpeg', 'webp', 'svg'];

        if (File::isDirectory($clientLogoDir)) {
            $logoFiles = collect(File::files($clientLogoDir))
                ->filter(fn ($file) => in_array(strtolower($file->getExtension()), $allowedExt, true))
                ->sortBy(fn ($file) => strtolower($file->getFilename()), SORT_NATURAL)
                ->values();

            foreach ($logoFiles as $file) {
                $filename = $file->getFilename();
                $rawName = pathinfo($filename, PATHINFO_FILENAME);
                $label = Str::headline(str_replace(['_', '-'], ' ', $rawName));

                $clients[] = [
                    'short' => Str::upper(Str::substr($rawName, 0, 5)),
                    'name' => $label,
                    'logo' => 'images/clients/' . rawurlencode($filename),
                ];
            }
        }

        if (empty($clients)) {
            $clients = $defaultClients;
        } else {
            $baseClients = $clients;
            while (count($clients) < 8) {
                $clients = array_merge($clients, $baseClients);
            }
        }

        // 7. Edukasi (terhubung langsung ke tabel edu_steps dari Admin)
        $eduSteps = EduStep::orderBy('step')->get();

        $educations = $eduSteps->isNotEmpty()
            ? $eduSteps->values()->map(function (EduStep $st, int $idx) {
                $stepNum = $idx + 1;
                return [
                    'id' => 'step-' . $st->id,
                    'number' => $st->step,
                    'step' => $stepNum,
                    'tab_title' => $st->title,
                    'program_label' => 'TAHAP ' . $st->step . ' • ' . strtoupper($st->duration),
                    'banner_title' => 'Tahap ' . $st->step,
                    'banner_subtitle' => $st->duration,
                    'title' => $st->title,
                    'desc' => $st->description,
                    'points' => [
                        'Durasi program: ' . $st->duration,
                        'Bimbingan langsung oleh mentor praktisi CV Natusi',
                        'Evaluasi kompetensi & portofolio terukur',
                        'Terintegrasi otomatis dengan sistem seleksi Admin Natusi',
                    ],
                    'cta' => 'Daftar ' . $st->title,
                ];
            })->all()
            : [];

        // 8. Lowongan Karier aktif (siap dipakai jika ingin ditambah seksi karier)
        $openJobs = JobVacancy::where('is_open', true)->latest()->get();

        return view('home', compact(
            'siteSettings',
            'homeId',
            'homeEn',
            'aboutSlides',
            'aboutOfferings',
            'services',
            'highlights',
            'director',
            'teamMembers',
            'projects',
            'legalities',
            'clients',
            'educations',
            'openJobs'
        ));
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:120',
            'company' => 'nullable|string|max:150',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:40',
            'service' => 'nullable|string|max:120',
            'message' => 'required|string|max:2000',
        ]);

        $msg = ConsultationMessage::create([
            'sender'  => $validated['name'],
            'company' => ! empty($validated['company']) ? $validated['company'] : 'Perorangan / Umum',
            'email'   => $validated['email'],
            'phone'   => ! empty($validated['phone']) ? $validated['phone'] : '-',
            'service' => ! empty($validated['service']) ? $validated['service'] : 'Konsultasi Umum',
            'source'  => 'Halaman Hubungi Kami',
            'subject' => 'Pesan Website dari ' . $validated['name'],
            'body'    => $validated['message'],
            'status'  => 'Belum Dibaca',
        ]);

        AdminNotification::create([
            'type'         => 'message',
            'title'        => 'Pesan Baru dari ' . $msg->sender,
            'description'  => Str::limit($msg->body, 110),
            'target_route' => 'admin.messages.index',
            'is_unread'    => true,
        ]);

        return back()->with('success', 'Pesan Anda telah terkirim dan tercatat di sistem Admin CV Natusi. Tim kami akan segera merespons dalam 15 menit.');
    }

    public function registerEducation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:120',
            'origin'        => 'required|string|max:150',
            'program'       => 'required|string|max:120',
            'portfolio_url' => 'nullable|string|max:255',
        ]);

        $applicant = EduApplicant::create([
            'name'               => $validated['name'],
            'origin'             => $validated['origin'],
            'program'            => $validated['program'],
            'batch'              => 'Batch Terbaru',
            'portfolio_url'      => $validated['portfolio_url'] ?? null,
            'status'             => 'Baru',
            'applied_date_label' => now()->translatedFormat('d M Y'),
        ]);

        AdminNotification::create([
            'type'         => 'education',
            'title'        => 'Pendaftar Edukasi Baru: ' . $applicant->name,
            'description'  => $applicant->origin . ' mendaftar program ' . $applicant->program,
            'target_route' => 'admin.education.index',
            'is_unread'    => true,
        ]);

        return back()->with('success', 'Pendaftaran program edukasi berhasil dikirim! Tim HR & Edukasi CV Natusi akan segera meninjau data Anda.');
    }
}
