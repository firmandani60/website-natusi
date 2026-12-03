<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\ConsultationMessage;
use App\Models\EduApplicant;
use App\Models\EduStep;
use App\Models\HomeAboutContent;
use App\Models\HomeAboutOffering;
use App\Models\JobVacancy;
use App\Models\LegalDocument;
use App\Models\Portfolio;
use App\Models\Partner;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Support\ContactSectionContent;
use App\Support\EducationPrograms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // 1. Pengaturan Website & Konten Beranda/Tentang (ID & EN)
        $siteSettings = SiteSetting::allAsMap();
        $homeId = HomeAboutContent::where('lang', 'ID')->first();
        $homeEn = HomeAboutContent::where('lang', 'EN')->first() ?? $homeId;
        $contactSection = [
            'ID' => ContactSectionContent::forLocale('ID', $homeId),
            'EN' => ContactSectionContent::forLocale('EN', $homeEn),
        ];

        $aboutOfferings = HomeAboutOffering::where('lang', 'ID')->orderBy('sort_order')->get();
        $aboutOfferingsEn = HomeAboutOffering::where('lang', 'EN')->orderBy('sort_order')->get();
        $heroLogoUrl = $homeId?->logo_path ? Storage::disk('public')->url($homeId->logo_path) : null;
        $heroBackgroundUrl = $homeId?->hero_background_path
            ? Storage::disk('public')->url($homeId->hero_background_path)
            : null;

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
                    'title_en' => $svc->title_en ?: $svc->title,
                    'description' => $svc->description,
                    'description_en' => $svc->description_en ?: $svc->description,
                    'items' => is_array($svc->items) ? $svc->items : [],
                    'items_en' => is_array($svc->items_en) && count($svc->items_en) ? $svc->items_en : (is_array($svc->items) ? $svc->items : []),
                    'gradient' => $style['gradient'],
                    'border' => $style['border'],
                ];
            })
            ->all();

        $highlights = [
            [
                'title' => 'Solusi Terukur & Skalabel',
                'title_en' => 'Scalable, Measurable Solutions',
                'desc' => 'Arsitektur sistem dirancang agar siap berkembang mengikuti pertumbuhan transaksi dan pengguna.',
                'desc_en' => 'System architecture designed to grow alongside your transactions and users.',
                'featured' => false,
            ],
            [
                'title' => 'Dukungan Teknis Penuh',
                'title_en' => 'End-to-End Technical Support',
                'desc' => 'Tim engineer kami mendampingi dari tahap perencanaan, peluncuran, hingga pemeliharaan berkala.',
                'desc_en' => 'Our engineers support you from planning and launch through ongoing maintenance.',
                'featured' => true,
            ],
            [
                'title' => 'Keamanan Data Terjamin',
                'title_en' => 'Reliable Data Security',
                'desc' => 'Menerapkan standar keamanan aplikasi modern untuk menjaga kerahasiaan data operasional perusahaan.',
                'desc_en' => 'Modern application security standards help protect your company\'s operational data.',
                'featured' => false,
            ],
        ];

        // 3. Tim & Struktur (langsung dari tabel team_members admin)
        $allTeam = TeamMember::where('is_active', true)->orderBy('sort_order')->get();
        $directorModel = $allTeam->first(fn ($m) => Str::contains(Str::lower($m->role), 'direktur')) ?? $allTeam->first();

        $director = $directorModel ? [
            'name' => $directorModel->name,
            'role' => $directorModel->role,
            'division' => $directorModel->division,
            'email' => $directorModel->email,
            'image' => $directorModel->image_path ? Storage::disk('public')->url($directorModel->image_path) : null,
        ] : [
            'name' => 'Arif Rahkman Hadi',
            'role' => 'Direktur Utama',
            'division' => '',
            'email' => '',
            'image' => null,
        ];

        $teamMembers = $allTeam
            ->reject(fn ($m) => $directorModel && $m->id === $directorModel->id)
            ->values()
            ->map(fn (TeamMember $m) => [
                'name' => $m->name,
                'role' => $m->role,
                'division' => $m->division,
                'email' => $m->email,
                'image' => $m->image_path ? Storage::disk('public')->url($m->image_path) : null,
            ])
            ->all();

        // 4. Portofolio (hanya proyek yang dipublikasikan di admin)
        $projects = Portfolio::where('is_published', true)
            ->latest()
            ->get()
            ->map(fn (Portfolio $p) => [
                'id' => $p->id,
                'title' => $p->project_title,
                'client' => $p->client,
                'category' => $p->category,
                'year' => $p->year,
                'desc' => $p->summary,
                'tech' => $p->tech,
                'tech_list' => $p->tech_list,
                'sample_images' => $p->sample_image_urls,
                'cover_url' => $p->cover_image_path ? Storage::disk('public')->url($p->cover_image_path) : null,
                'detail_url' => route('portfolio.show', $p),
                'banner' => $p->accent ?: 'from-blue-600 to-indigo-600',
            ])
            ->all();

        // 5. Dokumen Legalitas (hanya dokumen yang is_public = true di admin)
        $legalities = LegalDocument::where('is_public', true)
            ->get()
            ->filter(fn (LegalDocument $doc) => $doc->file_path
                && (Storage::disk('local')->exists($doc->file_path) || Storage::disk('public')->exists($doc->file_path)))
            ->map(function (LegalDocument $doc) {
                return [
                    'badge' => $doc->authority,
                    'title' => $doc->title,
                    'number' => $doc->number,
                    'detail' => $doc->detail,
                    'status' => $doc->is_verified ? 'Sudah ditinjau admin' : 'Belum ditinjau admin',
                    'is_verified' => $doc->is_verified,
                    'issued_date' => $doc->issued_date,
                    'file_size' => $doc->file_size,
                    'format' => strtoupper(pathinfo((string) $doc->file_path, PATHINFO_EXTENSION)),
                    'file_url' => route('legal.documents.view', $doc),
                ];
            })
            ->all();

        // 6. Partner logos managed through the CMS.
        $clients = Partner::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Partner $partner) => [
                'logo' => Storage::disk('public')->url($partner->logo_path),
            ])
            ->all();

        // 7. Edukasi (terhubung langsung ke tabel edu_steps dari Admin)
        $eduSteps = EduStep::orderBy('step')->get();
        $educations = $eduSteps->map(fn (EduStep $st) => [
            'number' => $st->step,
            'title' => $st->title,
            'duration' => $st->duration,
            'description' => $st->description,
        ])->all();
        $educationPrograms = EducationPrograms::all();

        // 8. Lowongan terbuka yang dikelola admin.
        $openJobs = JobVacancy::where('is_open', true)
            ->whereNotNull('deadline_date')
            ->whereDate('deadline_date', '>=', today())
            ->latest()
            ->get();
        $applicationJob = $openJobs->firstWhere('id', (int) request()->query('apply_job'));

        return view('home', compact(
            'siteSettings',
            'homeId',
            'homeEn',
            'contactSection',
            'aboutOfferings',
            'aboutOfferingsEn',
            'heroLogoUrl',
            'heroBackgroundUrl',
            'services',
            'highlights',
            'director',
            'teamMembers',
            'projects',
            'legalities',
            'clients',
            'educations',
            'educationPrograms',
            'openJobs',
            'applicationJob'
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

        return back()->with('success', 'Pesan Anda telah terkirim dan tercatat di sistem Admin CV Natusi. Tim kami akan menindaklanjutinya.');
    }

    public function registerEducation(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:120',
            'origin'        => 'required|string|max:150',
            'program'       => ['required', 'string', 'max:120', Rule::in(EducationPrograms::all())],
            'portfolio_url' => 'nullable|url|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->to(route('home') . '#edukasi')
                ->withErrors($validator, 'education')
                ->withInput();
        }

        $validated = $validator->validated();
        $applicant = EduApplicant::create([
            'name'               => $validated['name'],
            'origin'             => $validated['origin'],
            'program'            => $validated['program'],
            'batch'              => 'Belum ditentukan',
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

        return redirect()
            ->to(route('home') . '#edukasi')
            ->with('education_success', 'Pendaftaran berhasil dikirim. Tim Natusi akan meninjau data Anda.');
    }
}
