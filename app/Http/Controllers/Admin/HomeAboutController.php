<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\HomeAboutContent;
use App\Models\HomeAboutOffering;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        $offerings = HomeAboutOffering::where('lang', $lang)->orderBy('sort_order')->get();
        $imageContent = HomeAboutContent::where('lang', 'ID')->first() ?? $content;

        return view('admin.home-about.index', compact('content', 'imageContent', 'offerings', 'lang'));
    }

    public function update(Request $request, string $lang): RedirectResponse
    {
        $lang = strtoupper($lang);
        abort_unless(in_array($lang, ['ID', 'EN'], true), 404);

        $data = $request->validate([
            'offerings_submitted' => ['required', 'accepted'],
            'hero_eyebrow' => ['required', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string'],
            'hero_cta_primary' => ['required', 'string', 'max:80'],
            'hero_cta_secondary' => ['required', 'string', 'max:80'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'hero_background' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_logo' => ['sometimes', 'boolean'],
            'remove_hero_background' => ['sometimes', 'boolean'],
            'about_badge' => ['required', 'string', 'max:120'],
            'about_title' => ['required', 'string', 'max:255'],
            'about_desc' => ['required', 'string'],
            'about_years' => ['required', 'string', 'max:80'],
            'about_projects' => ['required', 'string', 'max:80'],
            'about_clients' => ['required', 'string', 'max:80'],
            'offerings' => ['nullable', 'array', 'max:12'],
            'offerings.*.id' => ['nullable', 'integer'],
            'offerings.*.icon' => ['nullable', 'string', 'max:40'],
            'offerings.*.title' => ['required', 'string', 'max:150'],
            'offerings.*.description' => ['required', 'string', 'max:2000'],
            'offerings.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'offerings.*.remove_image' => ['sometimes', 'boolean'],
        ]);

        foreach ($data['offerings'] ?? [] as $item) {
            if (! empty($item['id']) && ! HomeAboutOffering::where('lang', $lang)->whereKey($item['id'])->exists()) {
                abort(404);
            }
        }

        $content = HomeAboutContent::firstOrNew(['lang' => $lang]);
        $content->fill(collect($data)->only([
            'hero_eyebrow',
            'hero_title',
            'hero_subtitle',
            'hero_cta_primary',
            'hero_cta_secondary',
            'about_badge',
            'about_title',
            'about_desc',
            'about_years',
            'about_projects',
            'about_clients',
        ])->all());

        foreach ([
            'logo' => 'logo_path',
            'hero_background' => 'hero_background_path',
        ] as $input => $column) {
            if ($request->hasFile($input)) {
                $oldPath = $content->{$column};
                $content->{$column} = $request->file($input)->store('home-about', 'public');
                if ($oldPath) {
                    Storage::disk('public')->delete($oldPath);
                }
            } elseif ($request->boolean('remove_' . $input)) {
                if ($content->{$column}) {
                    Storage::disk('public')->delete($content->{$column});
                }
                $content->{$column} = null;
            }
        }

        $content->save();

        $offeringData = $data['offerings'] ?? [];
        $retainedIds = collect($offeringData)->pluck('id')->filter()->all();
        $removedOfferingsQuery = HomeAboutOffering::where('lang', $lang);
        if ($retainedIds) {
            $removedOfferingsQuery->whereNotIn('id', $retainedIds);
        }
        $removedOfferings = $removedOfferingsQuery->get();

        foreach ($removedOfferings as $offering) {
            if ($offering->image_path) {
                Storage::disk('public')->delete($offering->image_path);
            }
            $offering->delete();
        }

        foreach ($offeringData as $order => $item) {
            $offering = isset($item['id'])
                ? HomeAboutOffering::where('lang', $lang)->findOrFail($item['id'])
                : new HomeAboutOffering(['lang' => $lang]);

            $oldImage = $offering->image_path;
            if ($request->hasFile("offerings.{$order}.image")) {
                $offering->image_path = $request->file("offerings.{$order}.image")->store('home-about', 'public');
            } elseif ($request->boolean("offerings.{$order}.remove_image")) {
                $offering->image_path = null;
            }

            $offering->fill([
                'icon' => $item['icon'] ?? 'web',
                'title' => $item['title'],
                'description' => $item['description'],
                'sort_order' => $order,
            ])->save();

            if ($oldImage && $oldImage !== $offering->image_path) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        ActivityLog::record("Memperbarui konten Beranda & Tentang Kami ({$lang})", 'Beranda');

        return redirect()->route('admin.home-about.index', ['lang' => $lang])
            ->with('toast_success', "Konten Beranda & Tentang Kami ({$lang}) berhasil disimpan dan disinkronkan!");
    }
}
