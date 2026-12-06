<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EducationCardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_public_education_cards_and_whatsapp_links(): void
    {
        $user = User::factory()->create(['role' => 'Super Admin']);
        Storage::fake('public');

        $this->actingAs($user)
            ->get(route('admin.education.index', ['tab' => 'cards']))
            ->assertOk()
            ->assertSee('Kartu program edukasi')
            ->assertSee('Judul program')
            ->assertSee('Gambar kartu')
            ->assertSee('Lihat halaman');

        $this->get('/')
            ->assertOk()
            ->assertSee('Link Pendaftaran')
            ->assertSee('aria-disabled="true"', false);

        $this->actingAs($user)
            ->put(route('admin.education.programs.update'), [
                'programs' => [
                    [
                        'title' => 'PROGRAM DARI ADMIN',
                        'description' => 'Deskripsi terbaru dari editor kartu.',
                        'image' => UploadedFile::fake()->image('program.png'),
                        'button_url' => 'https://example.test/bootcamp',
                    ],
                    [
                        'title' => 'BOOTCAMP KHUSUS',
                        'description' => 'Materi intensif bersama mentor Natusi.',
                        'button_url' => '#kurikulum',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.education.index', ['tab' => 'cards']));

        $storedCards = json_decode(SiteSetting::getValue('education_programs'), true);
        $imagePath = $storedCards[0]['image_path'];
        $this->assertNotEmpty($imagePath);
        Storage::disk('public')->assertExists($imagePath);

        $this->get('/')
            ->assertOk()
            ->assertSee('PROGRAM DARI ADMIN')
            ->assertSee('Deskripsi terbaru dari editor kartu.')
            ->assertSee(Storage::disk('public')->url($imagePath), false)
            ->assertSee('Link Pendaftaran')
            ->assertSee('href="https://example.test/bootcamp"', false)
            ->assertSee('bg-blue-600 px-4 py-2.5 text-sm font-bold text-white', false)
            ->assertSee('href="#kurikulum"', false)
            ->assertSee('Informasi Lengkap')
            ->assertSee('https://wa.me/6281256601234?text=Halo%20Natusi', false)
            ->assertDontSee('Tahapan program')
            ->assertDontSee('Daftar program');

        $this->actingAs($user)
            ->put(route('admin.education.programs.update'), [
                'programs' => [
                    ['title' => 'PROGRAM DARI ADMIN', 'description' => 'Deskripsi terbaru dari editor kartu.', 'remove_image' => '1'],
                    ['title' => 'BOOTCAMP KHUSUS', 'description' => 'Materi intensif bersama mentor Natusi.'],
                ],
            ])
            ->assertRedirect(route('admin.education.index', ['tab' => 'cards']));

        $updatedCards = json_decode(SiteSetting::getValue('education_programs'), true);
        $this->assertNull($updatedCards[0]['image_path']);
        Storage::disk('public')->assertMissing($imagePath);
        $this->get('/')
            ->assertOk()
            ->assertSee('Link Pendaftaran')
            ->assertSee('aria-disabled="true"', false)
            ->assertDontSee('href="https://example.test/bootcamp"', false);
    }
}
