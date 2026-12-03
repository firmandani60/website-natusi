<?php

namespace Tests\Feature;

use App\Models\ConsultationMessage;
use App\Models\EduStep;
use App\Models\HomeAboutContent;
use App\Models\HomeAboutOffering;
use App\Models\JobVacancy;
use App\Models\LegalDocument;
use App\Models\Portfolio;
use App\Models\Partner;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_login_page_hides_demo_note_but_preserves_login_access(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('name="email" value="arif@natusi.co.id"', false)
            ->assertSee('name="password" value="password123"', false)
            ->assertSee('Ruang kerja administrator')
            ->assertDontSee('Akun Demo Default')
    }

    public function test_authenticated_admin_can_access_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);
        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertStatus(200)
            ->assertSee('Memeriksa status...')
            ->assertSee('refreshSystemStatus')
            ->assertDontSee('99.96% Uptime SLA');
    }

    public function test_admin_can_configure_a_google_maps_link_for_the_public_footer(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);
        $mapsUrl = 'https://maps.app.goo.gl/AbCd123';
        $settings = [
            'company_name' => 'CV Natusi Solusindo',
            'email' => 'contact@example.test',
            'phone' => '+62 21 5550 1234',
            'work_hours' => 'Senin - Jumat',
            'address' => 'Jl. Contoh No. 10, Jakarta',
            'google_maps_url' => 'maps.app.goo.gl/AbCd123',
            'default_lang' => 'ID',
        ];

        $this->actingAs($user)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('name="google_maps_url"', false)
            ->assertSee('sticky top-20', false)
            ->assertSee('Simpan Semua Pengaturan')
            ->assertSee('Salin link');

        $this->actingAs($user)
            ->put(route('admin.settings.update'), $settings)
            ->assertRedirect();

        $this->assertDatabaseHas('site_settings', [
            'key' => 'google_maps_url',
            'value' => $mapsUrl,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.$mapsUrl.'"', false)
            ->assertSee('Pratinjau peta bersifat ilustratif')
            ->assertSee('data-social-icon="instagram"', false)
            ->assertSee('data-social-icon="linkedin"', false)
            ->assertSee('data-social-icon="youtube"', false)
            ->assertSee('data-social-icon="tiktok"', false)
            ->assertDontSee('>IG<', false)
            ->assertDontSee('>IN<', false)
            ->assertDontSee('>YT<', false)
            ->assertDontSee('>TT<', false);

        $this->actingAs($user)
            ->put(route('admin.settings.update'), array_merge($settings, [
                'google_maps_url' => 'https://example.test/location',
            ]))
            ->assertSessionHasErrors('google_maps_url');

        $this->actingAs($user)
            ->put(route('admin.settings.update'), array_merge($settings, [
                'google_maps_url' => 'bukan tautan',
            ]))
            ->assertSessionHasErrors([
                'google_maps_url' => 'Masukkan tautan Google Maps lengkap, misalnya https://maps.app.goo.gl/tautan-lokasi.',
            ]);
    }

    public function test_whatsapp_buttons_use_the_phone_saved_in_site_settings(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->put(route('admin.settings.update'), [
                'company_name' => 'CV Natusi Solusindo',
                'email' => 'contact@example.test',
                'phone' => '0819-3884-5765',
                'work_hours' => 'Senin - Jumat',
                'address' => 'Jl. Contoh No. 10, Jakarta',
                'default_lang' => 'ID',
            ])
            ->assertRedirect();

        $response = $this->get('/')->assertOk();

        $this->assertSame(
            2,
            substr_count($response->getContent(), 'href="https://wa.me/6281938845765"')
        );
    }

    public function test_public_contact_education_and_career_forms_share_the_same_modal_design(): void
    {
        $response = $this->get('/')->assertOk();
        $content = $response->getContent();

        $this->assertSame(3, substr_count($content, 'class="site-modal-overlay"'));
        $this->assertSame(3, substr_count($content, 'class="site-modal-panel"'));
        $this->assertSame(3, substr_count($content, 'class="site-modal-form"'));
        $this->assertSame(3, substr_count($content, 'class="site-modal-actions"'));
        $this->assertStringContainsString('id="contact-modal-title"', $content);
        $this->assertStringContainsString('id="education-modal-title"', $content);
        $this->assertStringContainsString('id="application-modal-title"', $content);
    }

    public function test_authenticated_admin_can_check_live_application_and_database_status(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->getJson(route('admin.system-status'))
            ->assertOk()
            ->assertJsonPath('status', 'online')
            ->assertJsonStructure(['checked_at']);
    }

    public function test_system_status_check_requires_admin_authentication(): void
    {
        $this->get(route('admin.system-status'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_dashboard_compares_unique_visitors_with_the_same_elapsed_period_last_month(): void
    {
        $this->travelTo(Carbon::parse('2026-12-02 12:00:00'));

        DB::table('website_visits')->insert([
            ['session_id' => 'current-one', 'page_path' => '/', 'created_at' => '2026-12-01 09:00:00', 'updated_at' => '2026-12-01 09:00:00'],
            ['session_id' => 'current-one', 'page_path' => '/', 'created_at' => '2026-12-02 08:00:00', 'updated_at' => '2026-12-02 08:00:00'],
            ['session_id' => 'current-two', 'page_path' => '/', 'created_at' => '2026-12-02 10:00:00', 'updated_at' => '2026-12-02 10:00:00'],
            ['session_id' => 'current-after-period', 'page_path' => '/', 'created_at' => '2026-12-03 09:00:00', 'updated_at' => '2026-12-03 09:00:00'],
            ['session_id' => 'previous-one', 'page_path' => '/', 'created_at' => '2026-11-01 09:00:00', 'updated_at' => '2026-11-01 09:00:00'],
            ['session_id' => 'previous-one', 'page_path' => '/', 'created_at' => '2026-11-02 08:00:00', 'updated_at' => '2026-11-02 08:00:00'],
            ['session_id' => 'previous-after-period', 'page_path' => '/', 'created_at' => '2026-11-03 09:00:00', 'updated_at' => '2026-11-03 09:00:00'],
        ]);
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('visitorsThisMonth', 2)
            ->assertViewHas('visitorsPreviousPeriod', 1)
            ->assertViewHas('visitorGrowth', 100.0)
            ->assertSee('Sesi Pengunjung Unik Bulan Ini')
            ->assertSee('vs 1 sesi pada periode yang sama bulan lalu')
            ->assertSee('+100,0%');
    }

    public function test_dashboard_does_not_show_growth_when_there_is_no_previous_period_baseline(): void
    {
        $this->travelTo(Carbon::parse('2026-12-02 12:00:00'));
        DB::table('website_visits')->insert([
            ['session_id' => 'current-one', 'page_path' => '/', 'created_at' => '2026-12-01 09:00:00', 'updated_at' => '2026-12-01 09:00:00'],
        ]);
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('visitorGrowth', null)
            ->assertSee('Belum ada pembanding')
            ->assertSee('vs 0 sesi pada periode yang sama bulan lalu');
    }

    public function test_dashboard_chart_counts_contact_messages_and_labels_them_accurately(): void
    {
        ConsultationMessage::create([
            'sender' => 'Pengirim Tes',
            'company' => 'Perusahaan Tes',
            'email' => 'sender@example.test',
            'phone' => '-',
            'service' => 'Konsultasi Umum',
            'source' => 'Halaman Hubungi Kami',
            'subject' => 'Pesan uji',
            'body' => 'Pertanyaan uji.',
            'status' => 'Belum Dibaca',
        ]);
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('chartData', function (array $chartData): bool {
                $lastMessageCount = $chartData['messages'][count($chartData['messages']) - 1];

                return $lastMessageCount === 1;
            })
            ->assertSee('Pesan Formulir Kontak')
            ->assertDontSee('Konversi Konsultasi');
    }

    public function test_admin_can_manage_contact_section_content_one_language_at_a_time(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);
        $content = config('contact_section');
        $content['ID']['title'] = 'Kontak Bisnis Anda';
        $content['ID']['visual_value'] = 'Visual Indonesia diperbarui';
        $content['EN']['title'] = 'Contact Your Business Team';

        $this->actingAs($user)
            ->get(route('admin.messages.index', ['tab' => 'section', 'lang' => 'ID']))
            ->assertOk()
            ->assertSee('Atur Section Landing Page')
            ->assertSee('Ilustrasi di sisi kanan')
            ->assertSee('Teks utama ilustrasi')
            ->assertDontSee('Ready to Digitize Your Business?');

        $this->actingAs($user)
            ->put(route('admin.messages.section-content.update'), [
                'locale' => 'ID',
                'contact_section' => $content['ID'],
            ])
            ->assertRedirect(route('admin.messages.index', ['tab' => 'section', 'lang' => 'ID']));

        $this->actingAs($user)
            ->put(route('admin.messages.section-content.update'), [
                'locale' => 'EN',
                'contact_section' => $content['EN'],
            ])
            ->assertRedirect(route('admin.messages.index', ['tab' => 'section', 'lang' => 'EN']));

        $this->assertDatabaseHas('site_settings', ['key' => 'contact_section_id']);
        $this->assertDatabaseHas('site_settings', ['key' => 'contact_section_en']);

        $this->actingAs($user)
            ->get(route('admin.messages.index', ['tab' => 'section', 'lang' => 'EN']))
            ->assertOk()
            ->assertSee('Contact Your Business Team')
            ->assertDontSee('Kontak Bisnis Anda');

        $this->get('/')
            ->assertOk()
            ->assertSee('Kontak Bisnis Anda')
            ->assertSee('Visual Indonesia diperbarui')
            ->assertDontSee('99.98% Uptime SLA')
            ->assertDontSee('Rp 880.400.000');
    }

    public function test_admin_can_create_update_and_delete_about_offerings(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'Super Admin']);
        HomeAboutContent::create([
            'lang' => 'ID',
            'hero_eyebrow' => 'Brand',
            'hero_title' => 'Judul',
            'hero_subtitle' => 'Deskripsi hero',
            'hero_cta_primary' => 'Hubungi',
            'hero_cta_secondary' => 'WhatsApp',
            'about_badge' => 'Tentang Kami',
            'about_title' => 'Spesialisasi',
            'about_desc' => 'Deskripsi perusahaan',
            'about_years' => '6 Tahun',
            'about_projects' => '85 Proyek',
            'about_clients' => '48 Klien',
        ]);
        $existingOffering = HomeAboutOffering::create([
            'lang' => 'ID',
            'icon' => 'web',
            'title' => 'Judul lama',
            'description' => 'Deskripsi lama',
            'sort_order' => 0,
        ]);

        $payload = [
            'offerings_submitted' => '1',
            'hero_eyebrow' => 'Brand baru',
            'hero_title' => 'Judul baru',
            'hero_subtitle' => 'Deskripsi hero baru',
            'hero_cta_primary' => 'Kontak',
            'hero_cta_secondary' => 'WhatsApp',
            'about_badge' => 'Tentang Natusi',
            'about_title' => 'Solusi teknologi',
            'about_desc' => 'Deskripsi baru',
            'about_years' => '7 Tahun',
            'about_projects' => '90 Proyek',
            'about_clients' => '50 Klien',
            'logo' => UploadedFile::fake()->image('logo.png'),
            'hero_background' => UploadedFile::fake()->image('hero.jpg'),
            'offerings' => [
                [
                    'id' => $existingOffering->id,
                    'icon' => 'web',
                    'title' => 'Website Custom',
                    'description' => 'Membangun website bisnis.',
                    'image' => UploadedFile::fake()->image('website.png'),
                ],
                [
                    'icon' => 'mobile',
                    'title' => 'Aplikasi Mobile',
                    'description' => 'Membuat aplikasi mobile.',
                ],
            ],
        ];

        $this->actingAs($user)
            ->put(route('admin.home-about.update', 'ID'), $payload)
            ->assertRedirect(route('admin.home-about.index', ['lang' => 'ID']));

        $this->assertDatabaseHas('home_about_contents', [
            'lang' => 'ID',
            'hero_title' => 'Judul baru',
            'about_title' => 'Solusi teknologi',
        ]);
        $content = HomeAboutContent::where('lang', 'ID')->firstOrFail();
        $this->assertNotNull($content->logo_path);
        $this->assertNotNull($content->hero_background_path);
        Storage::disk('public')->assertExists($content->logo_path);
        Storage::disk('public')->assertExists($content->hero_background_path);
        $this->assertDatabaseHas('home_about_offerings', [
            'id' => $existingOffering->id,
            'title' => 'Website Custom',
        ]);
        $existingOffering->refresh();
        $this->assertNotNull($existingOffering->image_path);
        Storage::disk('public')->assertExists($existingOffering->image_path);

        $createdOffering = HomeAboutOffering::where('title', 'Aplikasi Mobile')->firstOrFail();
        $payload['offerings'] = [[
            'id' => $createdOffering->id,
            'icon' => 'mobile',
            'title' => 'Aplikasi Mobile',
            'description' => 'Membuat aplikasi mobile.',
        ]];

        $this->actingAs($user)
            ->put(route('admin.home-about.update', 'ID'), $payload)
            ->assertRedirect(route('admin.home-about.index', ['lang' => 'ID']));

        $this->assertDatabaseMissing('home_about_offerings', ['id' => $existingOffering->id]);
        $this->assertDatabaseHas('home_about_offerings', ['id' => $createdOffering->id, 'title' => 'Aplikasi Mobile']);
    }

    public function test_admin_can_open_home_about_editor(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->get(route('admin.home-about.index', ['lang' => 'ID']))
            ->assertOk()
            ->assertSee('Kartu spesialisasi');
    }

    public function test_portfolio_cover_and_case_study_are_published_on_clickable_pages(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'Super Admin']);
        $payload = [
            'client' => 'Instansi Uji',
            'category' => 'Software',
            'project_title' => 'Sistem Layanan Terpadu',
            'tech' => 'Laravel, MySQL',
            'year' => '2026',
            'summary' => 'Ringkasan proyek yang tampil pada kartu.',
            'project_details' => 'Detail rancangan dan alur pengerjaan sistem.',
            'challenge' => 'Data sebelumnya tersebar di beberapa proses.',
            'solution' => 'Menyatukan proses dalam satu aplikasi.',
            'complexity' => 'Integrasi beberapa modul dan kontrol akses.',
            'outcome' => 'Proses layanan tercatat dalam satu sistem.',
            'cover_image' => UploadedFile::fake()->image('cover.png', 1200, 675),
        ];

        $this->actingAs($user)
            ->post(route('admin.portfolio.store'), $payload)
            ->assertRedirect();

        $portfolio = Portfolio::where('project_title', 'Sistem Layanan Terpadu')->firstOrFail();
        $this->assertTrue($portfolio->is_published);
        Storage::disk('public')->assertExists($portfolio->cover_image_path);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sistem Layanan Terpadu')
            ->assertSee($portfolio->cover_image_path, false)
            ->assertSee(route('portfolio.show', $portfolio), false);

        $this->get(route('portfolio.show', $portfolio))
            ->assertOk()
            ->assertSee('data-case-study-hero', false)
            ->assertSee('id="project-overview"', false)
            ->assertSee('Gambaran umum')
            ->assertSee('Ringkasan proyek')
            ->assertSee('Detail rancangan dan alur pengerjaan sistem.')
            ->assertSee('Data sebelumnya tersebar di beberapa proses.')
            ->assertSee('Integrasi beberapa modul dan kontrol akses.')
            ->assertSee('Proses layanan tercatat dalam satu sistem.');

        $oldCoverImage = $portfolio->cover_image_path;
        $payload['cover_image'] = UploadedFile::fake()->image('cover-updated.png', 1200, 675);
        $payload['project_details'] = 'Detail proyek setelah diperbarui.';
        $this->actingAs($user)
            ->put(route('admin.portfolio.update', $portfolio), $payload)
            ->assertRedirect();

        $portfolio->refresh();
        $this->assertNotSame($oldCoverImage, $portfolio->cover_image_path);
        Storage::disk('public')->assertMissing($oldCoverImage);
        Storage::disk('public')->assertExists($portfolio->cover_image_path);
        $this->get(route('portfolio.show', $portfolio))
            ->assertOk()
            ->assertSee('Detail proyek setelah diperbarui.');

        $this->actingAs($user)
            ->delete(route('admin.portfolio.destroy', $portfolio))
            ->assertRedirect();
        Storage::disk('public')->assertMissing($portfolio->cover_image_path);
    }

    public function test_portfolio_detail_lists_other_published_projects_but_not_drafts(): void
    {
        $portfolio = Portfolio::create([
            'client' => 'Current Client',
            'project_title' => 'Current Published Project',
            'category' => 'Software',
            'year' => '2026',
            'tech' => 'Laravel',
            'summary' => 'Current project summary.',
            'project_details' => 'Current project details.',
            'is_published' => true,
        ]);
        $relatedPortfolio = Portfolio::create([
            'client' => 'Related Client',
            'project_title' => 'Related Published Project',
            'category' => 'Infrastructure',
            'year' => '2025',
            'tech' => 'Linux',
            'summary' => 'Related project summary.',
            'project_details' => 'Related project details.',
            'is_published' => true,
        ]);
        $draftPortfolio = Portfolio::create([
            'client' => 'Draft Client',
            'project_title' => 'Unpublished Draft Project',
            'category' => 'Software',
            'year' => '2025',
            'tech' => 'PHP',
            'summary' => 'Draft summary.',
            'project_details' => 'Draft details.',
            'is_published' => false,
        ]);

        $this->get(route('portfolio.show', $portfolio))
            ->assertOk()
            ->assertSee($relatedPortfolio->project_title)
            ->assertSee(route('portfolio.show', $relatedPortfolio), false)
            ->assertDontSee(route('portfolio.show', $draftPortfolio), false);
    }

    public function test_portfolio_contact_cta_opens_the_contact_modal_without_scroll_navigation(): void
    {
        $portfolio = Portfolio::create([
            'client' => 'Current Client',
            'project_title' => 'Current Published Project',
            'category' => 'Software',
            'year' => '2026',
            'tech' => 'Laravel',
            'summary' => 'Current project summary.',
            'project_details' => 'Current project details.',
            'is_published' => true,
        ]);

        $this->get(route('portfolio.show', $portfolio))
            ->assertOk()
            ->assertSee(route('home', ['contact' => '1']), false);

        $this->get(route('home', ['contact' => '1']))
            ->assertOk()
            ->assertSee('contactModal: true', false)
            ->assertSee('x-show="contactModal"', false);
    }

    public function test_unpublished_portfolio_case_study_is_not_publicly_accessible(): void
    {
        $portfolio = Portfolio::create([
            'client' => 'Klien Internal',
            'project_title' => 'Proyek Draf',
            'category' => 'Software',
            'year' => '2026',
            'tech' => 'Laravel',
            'summary' => 'Ringkasan internal.',
            'project_details' => 'Detail internal.',
            'is_published' => false,
        ]);

        $this->get(route('portfolio.show', $portfolio))->assertNotFound();
        $this->get('/')->assertDontSee('Proyek Draf');
    }

    public function test_public_homepage_renders_about_offerings_from_database(): void
    {
        HomeAboutContent::create([
            'lang' => 'ID',
            'hero_eyebrow' => 'Brand',
            'hero_title' => 'Judul',
            'hero_subtitle' => 'Deskripsi hero',
            'hero_cta_primary' => 'Hubungi',
            'hero_cta_secondary' => 'WhatsApp',
            'about_badge' => 'Tentang Kami',
            'about_title' => 'Spesialisasi',
            'about_desc' => 'Deskripsi perusahaan',
            'about_years' => '6 Tahun',
            'about_projects' => '85 Proyek',
            'about_clients' => '48 Klien',
        ]);
        HomeAboutOffering::create([
            'lang' => 'ID',
            'icon' => 'web',
            'title' => 'Konten dari database',
            'description' => 'Keterangan yang dikelola admin.',
            'sort_order' => 0,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Konten dari database')
            ->assertSee('Keterangan yang dikelola admin.');
    }

    public function test_team_member_photo_is_uploaded_replaced_and_deleted_with_profile(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->post(route('admin.team.store'), [
                'name' => 'Nadia Putri',
                'role' => 'UI/UX Designer',
                'division' => 'Desain Produk',
                'email' => '',
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('nadia.jpg'),
            ])
            ->assertRedirect();

        $member = TeamMember::where('name', 'Nadia Putri')->firstOrFail();
        $oldImage = $member->image_path;
        $this->assertNotEmpty($oldImage);
        $this->assertSame('', $member->email);
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($user)
            ->put(route('admin.team.update', $member), [
                'name' => 'Nadia Putri',
                'role' => 'Lead Designer',
                'division' => 'Desain Produk',
                'email' => '',
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('nadia-new.jpg'),
            ])
            ->assertRedirect();

        $member->refresh();
        $newImage = $member->image_path;
        $this->assertNotSame($oldImage, $newImage);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $this->actingAs($user)
            ->delete(route('admin.team.destroy', $member))
            ->assertRedirect();

        $this->assertDatabaseMissing('team_members', ['id' => $member->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_admin_can_open_team_editor(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->get(route('admin.team.index'))
            ->assertOk()
            ->assertSee('Foto profil')
            ->assertSee('Email kontak');
    }

    public function test_public_team_section_displays_member_photo_instead_of_initials(): void
    {
        TeamMember::create([
            'name' => 'Foto Tim',
            'role' => 'Direktur Utama',
            'division' => 'Executive Management',
            'initials' => 'FT',
            'email' => 'director@example.test',
            'image_path' => 'team-members/foto-tim.jpg',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('alt="Foto Tim"', false)
            ->assertSee('storage/team-members/foto-tim.jpg', false)
            ->assertSee('Executive Management')
            ->assertSee('mailto:director@example.test', false)
            ->assertDontSee('>FT<', false);
    }

    public function test_admin_can_create_publish_update_and_delete_legal_document(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->post(route('admin.legal.store'), [
                'title' => 'Nomor Induk Berusaha',
                'authority' => 'OSS',
                'number' => 'NIB-TEST-2026',
                'issued_date' => '2 Desember 2026',
                'detail' => 'Dokumen izin usaha.',
                'document_file' => UploadedFile::fake()->image('nib.png'),
            ])
            ->assertRedirect();

        $document = LegalDocument::where('number', 'NIB-TEST-2026')->firstOrFail();
        $originalPath = $document->file_path;
        $this->assertFalse($document->is_public);
        $this->assertFalse($document->is_verified);
        Storage::disk('local')->assertExists($originalPath);
        $this->get(route('legal.documents.view', $document))->assertNotFound();
        $this->actingAs($user)->get(route('admin.legal.view', $document))->assertOk();

        $this->actingAs($user)
            ->patch(route('admin.legal.toggle', $document))
            ->assertRedirect();
        $document->refresh();
        $this->assertTrue($document->is_public);
        $this->get(route('legal.documents.view', $document))->assertOk();
        $this->get('/')
            ->assertOk()
            ->assertSee('Nomor Induk Berusaha')
            ->assertSee('Lihat dokumen')
            ->assertSee('bg-blue-700', false);

        $this->actingAs($user)
            ->put(route('admin.legal.update', $document), [
                'title' => 'Nomor Induk Berusaha',
                'authority' => 'OSS',
                'number' => 'NIB-TEST-2026',
                'issued_date' => '2 Desember 2026',
                'detail' => 'Dokumen izin usaha.',
                'remove_file' => '1',
                'is_public' => '1',
            ])
            ->assertSessionHasErrors('is_public');
        Storage::disk('local')->assertExists($originalPath);

        $this->actingAs($user)
            ->put(route('admin.legal.update', $document), [
                'title' => 'NIB Diperbarui',
                'authority' => 'OSS',
                'number' => 'NIB-TEST-UPDATED',
                'issued_date' => '3 Desember 2026',
                'detail' => 'Informasi dokumen terbaru.',
                'document_file' => UploadedFile::fake()->image('nib-updated.png'),
                'is_public' => '1',
                'is_verified' => '1',
            ])
            ->assertRedirect();

        $document->refresh();
        $updatedPath = $document->file_path;
        $this->assertNotSame($originalPath, $updatedPath);
        Storage::disk('local')->assertMissing($originalPath);
        Storage::disk('local')->assertExists($updatedPath);
        $this->assertTrue($document->is_public);
        $this->assertTrue($document->is_verified);

        $this->actingAs($user)
            ->delete(route('admin.legal.destroy', $document))
            ->assertRedirect();
        $this->assertDatabaseMissing('legal_documents', ['id' => $document->id]);
        Storage::disk('local')->assertMissing($updatedPath);
    }

    public function test_publication_requires_a_file_and_private_documents_stay_hidden(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'Super Admin']);
        $document = LegalDocument::create([
            'title' => 'Dokumen Internal',
            'authority' => 'Internal',
            'number' => 'INTERNAL-1',
            'issued_date' => '2 Desember 2026',
            'detail' => 'Tidak untuk publik.',
            'file_path' => null,
            'file_size' => 'Tidak ada file',
            'is_verified' => false,
            'is_public' => false,
            'stamp_color' => 'blue',
        ]);

        $this->actingAs($user)
            ->patch(route('admin.legal.toggle', $document))
            ->assertRedirect()
            ->assertSessionHas('toast_error');
        $this->get(route('legal.documents.view', $document))->assertNotFound();
        $this->actingAs($user)->get(route('admin.legal.view', $document))->assertNotFound();

        $this->actingAs($user)
            ->get(route('admin.legal.index'))
            ->assertOk()
            ->assertSee('Dokumen Legalitas')
            ->assertSee('Belum ditinjau admin')
            ->assertSee('id="legal-search"', false)
            ->assertSee('id="legal-filter"', false)
            ->assertSee('data-legal-card', false)
            ->assertSee('File tidak tersedia')
            ->assertSee('Tidak ada dokumen yang cocok');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Dokumen Internal')
            ->assertSee('Belum ada dokumen legalitas yang dipublikasikan.');
    }

    public function test_admin_curriculum_changes_are_reflected_on_the_public_page(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);
        $steps = collect([
            ['step' => '01', 'title' => 'Orientasi', 'duration' => 'Minggu 1', 'description' => 'Pengenalan program.'],
            ['step' => '02', 'title' => 'Pelatihan', 'duration' => 'Minggu 2-4', 'description' => 'Materi dasar.'],
            ['step' => '03', 'title' => 'Proyek', 'duration' => 'Minggu 5-8', 'description' => 'Praktik proyek.'],
            ['step' => '04', 'title' => 'Evaluasi', 'duration' => 'Minggu 9', 'description' => 'Evaluasi hasil.'],
        ])->map(fn (array $data) => EduStep::create($data));

        $this->actingAs($user)
            ->get(route('admin.education.index', ['tab' => 'curriculum']))
            ->assertOk()
            ->assertSee('Konten landing page')
            ->assertSee('Lihat halaman');

        $payload = $steps->values()->map(fn (EduStep $step, int $index) => [
            'id' => $step->id,
            'title' => $index === 0 ? 'Tahap diperbarui dari admin' : $step->title,
            'duration' => $step->duration,
            'description' => $index === 0 ? 'Deskripsi terbaru dari editor kurikulum.' : $step->description,
        ])->all();

        $this->actingAs($user)
            ->put(route('admin.education.steps.update'), ['steps' => $payload])
            ->assertRedirect(route('admin.education.index', ['tab' => 'curriculum']));

        $this->get('/')
            ->assertOk()
            ->assertSee('Tahap diperbarui dari admin')
            ->assertSee('Deskripsi terbaru dari editor kurikulum.')
            ->assertSee('Minggu 1')
            ->assertSee('Magang Programmer')
            ->assertDontSee('Terintegrasi otomatis dengan sistem seleksi Admin Natusi');
    }

    public function test_public_education_form_and_admin_use_the_same_program_choices(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Pilih program')
            ->assertSee('BootCamp Fullstack')
            ->assertSee('Magang Jaringan &amp; Cloud', false);

        $this->post(route('education.register'), [
            'name' => 'Peserta Uji',
            'origin' => 'Kampus Uji',
            'program' => 'Tahap Orientasi',
        ])->assertRedirect(route('home').'#edukasi')
            ->assertSessionHasErrors(['program'], null, 'education');

        $this->get('/')
            ->assertOk()
            ->assertSee('Pendaftaran belum terkirim')
            ->assertSee('eduModal: true', false);

        $this->post(route('education.register'), [
            'name' => 'Peserta Uji',
            'origin' => 'Kampus Uji',
            'program' => 'BootCamp Fullstack',
        ])->assertRedirect()
            ->assertSessionHas('education_success');

        $this->assertDatabaseHas('edu_applicants', [
            'name' => 'Peserta Uji',
            'program' => 'BootCamp Fullstack',
            'batch' => 'Belum ditentukan',
            'status' => 'Baru',
        ]);
    }

    public function test_admin_can_add_applicant_with_selected_batch_and_portfolio(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->post(route('admin.education.applicants.store'), [
                'name' => 'Peserta Admin',
                'origin' => 'SMK Uji',
                'program' => 'Magang Programmer',
                'batch' => 'Batch 18',
                'portfolio_url' => 'https://github.com/peserta',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('edu_applicants', [
            'name' => 'Peserta Admin',
            'program' => 'Magang Programmer',
            'batch' => 'Batch 18',
            'portfolio_url' => 'https://github.com/peserta',
        ]);
    }

    public function test_admin_education_applicants_page_has_empty_state_and_shared_program_choices(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->get(route('admin.education.index'))
            ->assertOk()
            ->assertSee('Belum ada pendaftar')
            ->assertSee('Tambah pendaftar')
            ->assertSee('Pilih program')
            ->assertSee('BootCamp Fullstack')
            ->assertSee('Batch (opsional)');
    }

    public function test_public_career_section_lists_only_open_vacancies_and_routes_questions_to_contact(): void
    {
        JobVacancy::create([
            'title' => 'Administrator Sistem',
            'department' => 'Infrastruktur',
            'type' => 'Full-time',
            'location' => 'Jakarta',
            'deadline' => '2026-12-31',
            'deadline_date' => '2026-12-31',
            'is_open' => true,
        ]);
        JobVacancy::create([
            'title' => 'Posisi Ditutup',
            'department' => 'Engineering',
            'type' => 'Kontrak Proyek',
            'location' => 'Remote',
            'deadline' => '2026-12-31',
            'deadline_date' => '2026-12-31',
            'is_open' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="karier"', false)
            ->assertSee('Administrator Sistem')
            ->assertDontSee('Posisi Ditutup')
            ->assertSee('Tanya posisi')
            ->assertSee('Lamar posisi ini')
            ->assertSee('Dibuka')
            ->assertSee('CV diterima dalam format PDF, DOC, atau DOCX')
            ->assertSee('value="Lowongan: Administrator Sistem"', false)
            ->assertSee('id: \'karier\'', false);
    }

    public function test_admin_uses_calendar_deadline_and_expired_jobs_disappear_from_public_page(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);
        $deadline = today()->addDays(3)->toDateString();

        $this->actingAs($user)
            ->post(route('admin.careers.store'), [
                'title' => 'Analis Data',
                'department' => 'Data',
                'type' => 'Full-time',
                'location' => 'Jakarta',
                'deadline_date' => $deadline,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('job_vacancies', [
            'title' => 'Analis Data',
            'deadline' => $deadline,
            'is_open' => true,
        ]);
        $this->assertSame(
            $deadline,
            JobVacancy::where('title', 'Analis Data')->firstOrFail()->deadline_date->toDateString()
        );
        $this->get('/')
            ->assertOk()
            ->assertSee('Analis Data')
            ->assertSee(today()->addDays(3)->format('d/m/Y'));

        JobVacancy::create([
            'title' => 'Lowongan Kedaluwarsa',
            'department' => 'Teknologi',
            'type' => 'Full-time',
            'location' => 'Remote',
            'deadline' => today()->subDay()->toDateString(),
            'deadline_date' => today()->subDay()->toDateString(),
            'is_open' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Lowongan Kedaluwarsa')
            ->assertSee('Analis Data');

        $this->actingAs($user)
            ->get(route('admin.careers.index'))
            ->assertOk()
            ->assertSee('Kedaluwarsa')
            ->assertSee('type="date"', false);
    }

    public function test_candidate_can_apply_with_private_cv_and_admin_can_manage_application(): void
    {
        Storage::fake('local');
        $job = JobVacancy::create([
            'title' => 'Backend Developer',
            'department' => 'Engineering',
            'type' => 'Full-time',
            'location' => 'Hybrid',
            'deadline' => today()->addDays(5)->toDateString(),
            'deadline_date' => today()->addDays(5)->toDateString(),
            'is_open' => true,
        ]);

        $this->post(route('careers.apply', $job), [
            'application_name' => 'Rani Pratama',
            'application_email' => 'rani@example.test',
            'application_phone' => '+628123456789',
            'cover_letter' => 'Saya tertarik bergabung.',
            'resume' => UploadedFile::fake()->createWithContent('rani-cv.pdf', "%PDF-1.4\n%%EOF"),
        ])->assertRedirect(route('home').'#karier')
            ->assertSessionHas('application_success');

        $application = $job->applications()->firstOrFail();
        $this->assertDatabaseHas('job_applications', [
            'job_vacancy_id' => $job->id,
            'name' => 'Rani Pratama',
            'status' => 'Baru',
        ]);
        Storage::disk('local')->assertExists($application->resume_path);
        $this->assertDatabaseHas('admin_notifications', [
            'type' => 'career_application',
            'target_route' => 'admin.careers.applications',
        ]);

        $this->get(route('admin.careers.resume', $application))
            ->assertRedirect('/admin/login');

        $admin = User::factory()->create(['role' => 'Super Admin']);
        $this->actingAs($admin)
            ->get(route('admin.careers.applications'))
            ->assertOk()
            ->assertSee('Rani Pratama')
            ->assertSee('Backend Developer')
            ->assertSee('Unduh CV');

        $this->actingAs($admin)
            ->get(route('admin.careers.resume', $application))
            ->assertOk();

        $this->actingAs($admin)
            ->patch(route('admin.careers.application-status', $application), [
                'status' => 'Ditinjau',
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'Ditinjau',
        ]);
    }

    public function test_expired_vacancies_cannot_receive_applications(): void
    {
        $job = JobVacancy::create([
            'title' => 'Posisi Tutup Otomatis',
            'department' => 'Teknologi',
            'type' => 'Full-time',
            'location' => 'Remote',
            'deadline' => today()->subDay()->toDateString(),
            'deadline_date' => today()->subDay()->toDateString(),
            'is_open' => true,
        ]);

        $this->post(route('careers.apply', $job), [])
            ->assertRedirect(route('home').'#karier')
            ->assertSessionHas('application_error', 'Lowongan ini sudah ditutup atau melewati batas waktu.');

        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_invalid_application_reopens_the_selected_job_form_with_errors(): void
    {
        $job = JobVacancy::create([
            'title' => 'Project Engineer',
            'department' => 'Engineering',
            'type' => 'Full-time',
            'location' => 'Remote',
            'deadline' => today()->addDays(5)->toDateString(),
            'deadline_date' => today()->addDays(5)->toDateString(),
            'is_open' => true,
        ]);

        $this->post(route('careers.apply', $job), [
            'application_name' => 'Calon Pelamar',
            'application_email' => 'email-tidak-valid',
            'application_phone' => '+628123456789',
        ])->assertRedirect(route('home', ['apply_job' => $job->id]).'#karier')
            ->assertSessionHasErrors(['application_email', 'resume'], null, 'application');

        $this->get(route('home', ['apply_job' => $job->id]))
            ->assertOk()
            ->assertSee('applicationModal: true', false)
            ->assertSee('Lamaran belum terkirim');
    }

    public function test_career_admin_and_public_page_show_an_honest_empty_state(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada lowongan yang dibuka')
            ->assertSee('id="career-empty-state"', false)
            ->assertSee('Hubungi tim Natusi')
            ->assertDontSee('Fullstack Developer');

        $this->actingAs($user)
            ->get(route('admin.careers.index'))
            ->assertOk()
            ->assertSee('Belum ada lowongan riil')
            ->assertSee('0 Posisi')
            ->assertDontSee('Total Pelamar Masuk');
    }

    public function test_contact_form_messages_are_available_in_admin_consultation_inbox(): void
    {
        $this->post(route('contact.send'), [
            'name' => 'Pengunjung Karier',
            'company' => '',
            'email' => 'visitor@example.test',
            'phone' => '',
            'service' => 'Lowongan: Administrator Sistem',
            'message' => 'Saya ingin bertanya mengenai posisi ini.',
        ])->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('consultation_messages', [
            'sender' => 'Pengunjung Karier',
            'service' => 'Lowongan: Administrator Sistem',
            'source' => 'Halaman Hubungi Kami',
        ]);

        $user = User::factory()->create(['role' => 'Super Admin']);
        $this->actingAs($user)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Pengunjung Karier')
            ->assertSee('Saya ingin bertanya mengenai posisi ini.');
    }

    public function test_partner_logos_can_be_created_replaced_and_removed_from_the_public_section(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->post(route('admin.partners.store'), [
                'logos' => [UploadedFile::fake()->image('partner.png')],
            ])
            ->assertRedirect();

        $partner = Partner::firstOrFail();
        $oldLogo = $partner->logo_path;
        Storage::disk('public')->assertExists($oldLogo);
        $this->get('/')
            ->assertOk()
            ->assertSee($oldLogo);

        $this->actingAs($user)
            ->put(route('admin.partners.update', $partner), [
                'logo' => UploadedFile::fake()->image('partner-new.png'),
            ])
            ->assertRedirect();

        $partner->refresh();
        $this->assertNotSame($oldLogo, $partner->logo_path);
        Storage::disk('public')->assertMissing($oldLogo);
        Storage::disk('public')->assertExists($partner->logo_path);

        $this->actingAs($user)
            ->delete(route('admin.partners.destroy', $partner))
            ->assertRedirect();
        Storage::disk('public')->assertMissing($partner->logo_path);
        $this->get('/')
            ->assertOk()
            ->assertSee('Logo partner akan ditampilkan di sini.');
    }

    public function test_admin_can_upload_multiple_partner_logos_in_one_batch(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->post(route('admin.partners.store'), [
                'logos' => [
                    UploadedFile::fake()->image('partner-one.png'),
                    UploadedFile::fake()->image('partner-two.png'),
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('toast_success', '2 logo partner berhasil ditambahkan.');

        $partners = Partner::orderBy('sort_order')->get();
        $this->assertCount(2, $partners);
        $this->assertNotSame($partners[0]->sort_order, $partners[1]->sort_order);
        foreach ($partners as $partner) {
            Storage::disk('public')->assertExists($partner->logo_path);
        }

        $this->get('/')
            ->assertOk()
            ->assertSee($partners[0]->logo_path)
            ->assertSee($partners[1]->logo_path);

        $this->actingAs($user)
            ->get(route('admin.partners.index'))
            ->assertOk()
            ->assertSee('Pilih beberapa gambar sekaligus')
            ->assertSee('name="logos[]"', false)
            ->assertSee('multiple', false)
            ->assertSee('partner-file-preview')
            ->assertSee('max-h-[calc(100vh-1.5rem)]', false)
            ->assertSee('sticky bottom-0', false)
            ->assertSee('id="partner-submit"', false)
            ->assertSee('max-h-52 space-y-2 overflow-y-auto', false);
    }

    public function test_admin_manages_dynamic_education_program_choices_used_by_public_registration(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);
        $programs = ['Web Application Internship', 'Product Design Bootcamp'];

        $this->actingAs($user)
            ->put(route('admin.education.programs.update'), ['programs' => $programs])
            ->assertRedirect(route('admin.education.index', ['tab' => 'programs']));

        $this->get('/')
            ->assertOk()
            ->assertSee('Web Application Internship')
            ->assertSee('Product Design Bootcamp')
            ->assertDontSee('BootCamp Fullstack');

        $this->post(route('education.register'), [
            'name' => 'Program Participant',
            'origin' => 'Test Campus',
            'program' => 'Product Design Bootcamp',
        ])->assertRedirect()
            ->assertSessionHas('education_success');

        $this->assertDatabaseHas('edu_applicants', [
            'name' => 'Program Participant',
            'program' => 'Product Design Bootcamp',
        ]);

        $this->actingAs($user)
            ->get(route('admin.education.index'))
            ->assertOk()
            ->assertSee('Program yang dipilih & Batch', false)
            ->assertSee('Product Design Bootcamp');
    }

    public function test_admin_language_switch_updates_dashboard_and_navigation_copy(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->get(route('admin.switch-lang', 'EN'))
            ->assertRedirect();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('NATUSI WEBSITE PERFORMANCE OVERVIEW')
            ->assertSee('CONTENT MANAGEMENT')
            ->assertSee('Unique Visitor Sessions This Month');
    }

    public function test_portfolio_sample_images_are_shown_on_case_study_and_deleted_with_project(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'Super Admin']);
        $this->actingAs($user)
            ->post(route('admin.portfolio.store'), [
                'client' => 'Sample Client',
                'category' => 'Software',
                'project_title' => 'Sample Gallery Project',
                'tech' => 'Laravel',
                'year' => '2026',
                'summary' => 'Portfolio summary.',
                'project_details' => 'Portfolio details.',
                'cover_image' => UploadedFile::fake()->image('cover.jpg'),
                'sample_images' => [
                    UploadedFile::fake()->image('screen-one.jpg'),
                    UploadedFile::fake()->image('screen-two.jpg'),
                ],
            ])
            ->assertRedirect();

        $portfolio = Portfolio::where('project_title', 'Sample Gallery Project')->firstOrFail();
        $samplePaths = $portfolio->sample_image_paths;
        $this->assertCount(2, $samplePaths);
        foreach ($samplePaths as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $this->get(route('portfolio.show', $portfolio))
            ->assertOk()
            ->assertSee('Galeri proyek')
            ->assertSee('id="project-gallery"', false)
            ->assertSee($samplePaths[0]);

        $this->actingAs($user)
            ->delete(route('admin.portfolio.destroy', $portfolio))
            ->assertRedirect();
        foreach ($samplePaths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_admin_can_append_multiple_sample_images_and_replace_existing_samples(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'Super Admin']);

        $this->actingAs($user)
            ->post(route('admin.portfolio.store'), [
                'client' => 'Sample Client',
                'category' => 'Software',
                'project_title' => 'Multi Image Project',
                'tech' => 'Laravel',
                'year' => '2026',
                'summary' => 'Project summary.',
                'project_details' => 'Project details.',
                'cover_image' => UploadedFile::fake()->image('cover.jpg'),
                'sample_images' => [
                    UploadedFile::fake()->image('existing-one.jpg'),
                    UploadedFile::fake()->image('existing-two.jpg'),
                ],
            ])
            ->assertRedirect();

        $portfolio = Portfolio::where('project_title', 'Multi Image Project')->firstOrFail();
        $existingPaths = $portfolio->sample_image_paths;
        $this->actingAs($user)
            ->get(route('admin.portfolio.index'))
            ->assertOk()
            ->assertSee('name="sample_images[]"', false)
            ->assertSee('multiple', false)
            ->assertSee('Pilih satu atau beberapa gambar sekaligus');

        $this->actingAs($user)
            ->put(route('admin.portfolio.update', $portfolio), [
                'client' => $portfolio->client,
                'category' => $portfolio->category,
                'project_title' => $portfolio->project_title,
                'tech' => $portfolio->tech,
                'year' => $portfolio->year,
                'summary' => $portfolio->summary,
                'project_details' => $portfolio->project_details,
                'sample_images' => [
                    UploadedFile::fake()->image('added-one.jpg'),
                    UploadedFile::fake()->image('added-two.jpg'),
                ],
            ])
            ->assertRedirect();

        $portfolio->refresh();
        $this->assertCount(4, $portfolio->sample_image_paths);
        foreach ($existingPaths as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $previousPaths = $portfolio->sample_image_paths;
        $this->actingAs($user)
            ->put(route('admin.portfolio.update', $portfolio), [
                'client' => $portfolio->client,
                'category' => $portfolio->category,
                'project_title' => $portfolio->project_title,
                'tech' => $portfolio->tech,
                'year' => $portfolio->year,
                'summary' => $portfolio->summary,
                'project_details' => $portfolio->project_details,
                'remove_sample_images' => '1',
                'sample_images' => [UploadedFile::fake()->image('replacement.jpg')],
            ])
            ->assertRedirect();

        $portfolio->refresh();
        $this->assertCount(1, $portfolio->sample_image_paths);
        foreach ($previousPaths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_service_can_store_english_copy_for_the_landing_page_language_switcher(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);
        $this->actingAs($user)
            ->post(route('admin.services.store'), [
                'title' => 'Keamanan Jaringan',
                'title_en' => 'Network Security',
                'category' => 'SECURITY',
                'icon' => 'shield',
                'description' => 'Perlindungan jaringan perusahaan.',
                'description_en' => 'Protect your business network.',
                'items_csv' => 'Audit keamanan, Firewall',
                'items_en_csv' => 'Security audit, Firewall',
            ])
            ->assertRedirect();

        $service = Service::where('title', 'Keamanan Jaringan')->firstOrFail();
        $this->assertSame('Network Security', $service->title_en);
        $this->assertSame(['Security audit', 'Firewall'], $service->items_en);
        $this->get('/')
            ->assertOk()
            ->assertSee('Network Security')
            ->assertSee('Security audit')
            ->assertSee('Protect your business network.')
            ->assertSee('Discuss this service');
    }

    public function test_landing_language_switcher_has_english_copy_and_is_available_with_a_built_asset_manifest(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js')
            ->assertSee('Technology that moves your business forward')
            ->assertSee('Build Your Career with Natusi')
            ->assertSee('setLanguage(language)');
    }
}
