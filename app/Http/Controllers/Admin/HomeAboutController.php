<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\HomeAboutContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeAboutController extends Controller
{
    public function index(Request $request): View
    {
        $lang = strtoupper($request->get('lang', session('cms_lang', 'ID')));
        if (!in_array($lang, ['ID', 'EN'])) {
            $lang = 'ID';
        }
        session(['cms_lang' => $lang]);

        $content = HomeAboutContent::firstOrCreate(
            ['lang' => $lang],
            [
                'hero_eyebrow' => 'CV NATUSI SOLUSINDO',
                'hero_title' => 'Mengenal Solusi Bisnis Natusi',
                'hero_subtitle' => 'Optimalkan operasional bisnis Anda dengan layanan IT yang terukur dan terintegrasi.',
                'hero_cta_primary' => 'Hubungi Kami',
                'hero_cta_secondary' => 'Chat WhatsApp',
                'about_badge' => $lang === 'ID' ? 'TENTANG KAMI' : 'ABOUT US',
                'about_title' => 'Mitra Transformasi Digital Terpercaya',
                'about_desc' => 'CV Natusi Solusindo adalah Software House & Hardware Supplier.',
                'about_years' => '6+ Tahun Pengalaman',
                'about_projects' => '85+ Proyek Tuntas',
                'about_clients' => '48+ Klien Aktif',
            ]
        );

        return view('admin.home-about.index', compact('content', 'lang'));
    }

    public function update(Request $request, string $lang): RedirectResponse
    {
        $lang = strtoupper($lang);
        $data = $request->validate([
            'hero_eyebrow' => ['required', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string'],
            'hero_cta_primary' => ['required', 'string', 'max:80'],
            'hero_cta_secondary' => ['required', 'string', 'max:80'],
            'about_title' => ['required', 'string', 'max:255'],
            'about_desc' => ['required', 'string'],
            'about_years' => ['required', 'string', 'max:80'],
            'about_projects' => ['required', 'string', 'max:80'],
            'about_clients' => ['required', 'string', 'max:80'],
        ]);

        HomeAboutContent::updateOrCreate(['lang' => $lang], $data);
        ActivityLog::record("Memperbarui konten Beranda & Tentang Kami ({$lang})", 'Beranda');

        return redirect()->route('admin.home-about.index', ['lang' => $lang])
            ->with('toast_success', "Konten Beranda & Tentang Kami ({$lang}) berhasil disimpan dan disinkronkan!");
    }
}
