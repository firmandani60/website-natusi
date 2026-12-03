<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->get('category', 'Semua');
        $viewMode = $request->get('view', 'grid');

        $query = Portfolio::latest();
        if ($category !== 'Semua') {
            $query->where('category', $category);
        }

        $portfolios = $query->get();
        $categories = ['Semua', 'Software', 'Infrastruktur', 'Hardware', 'Konsultasi'];

        return view('admin.portfolio.index', compact('portfolios', 'categories', 'category', 'viewMode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(['Software', 'Infrastruktur', 'Hardware', 'Konsultasi'])],
            'project_title' => ['required', 'string', 'max:255'],
            'tech' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:10'],
            'summary' => ['required', 'string'],
            'project_details' => ['required', 'string', 'max:20000'],
            'challenge' => ['nullable', 'string', 'max:10000'],
            'solution' => ['nullable', 'string', 'max:20000'],
            'complexity' => ['nullable', 'string', 'max:10000'],
            'outcome' => ['nullable', 'string', 'max:20000'],
            'cover_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sample_images' => ['nullable', 'array', 'max:8'],
            'sample_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $accents = ['from-blue-600 to-indigo-700', 'from-natusi-navy to-blue-600', 'from-cyan-600 to-blue-700', 'from-emerald-600 to-teal-700'];
        $coverImagePath = $request->file('cover_image')->store('portfolios', 'public');
        $sampleImagePaths = collect($request->file('sample_images', []))
            ->map(fn ($image) => $image->store('portfolios/samples', 'public'))
            ->all();
        unset($data['cover_image']);
        unset($data['sample_images']);

        $portfolio = Portfolio::create([
            ...$data,
            'cover_image_path' => $coverImagePath,
            'sample_image_paths' => $sampleImagePaths,
            'accent' => $accents[array_rand($accents)],
            'is_published' => true,
        ]);

        ActivityLog::record("Menambahkan proyek portofolio baru \"{$portfolio->client}\"", 'Portofolio');

        return back()->with('toast_success', "Portofolio \"{$portfolio->client}\" berhasil ditambahkan!");
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $maxAdditionalSamples = $request->boolean('remove_sample_images')
            ? 8
            : max(0, 8 - count($portfolio->sample_image_paths ?? []));

        $data = $request->validate([
            'client' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(['Software', 'Infrastruktur', 'Hardware', 'Konsultasi'])],
            'project_title' => ['required', 'string', 'max:255'],
            'tech' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:10'],
            'summary' => ['required', 'string'],
            'project_details' => ['required', 'string', 'max:20000'],
            'challenge' => ['nullable', 'string', 'max:10000'],
            'solution' => ['nullable', 'string', 'max:20000'],
            'complexity' => ['nullable', 'string', 'max:10000'],
            'outcome' => ['nullable', 'string', 'max:20000'],
            'cover_image' => [$portfolio->cover_image_path ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sample_images' => ['nullable', 'array', 'max:' . $maxAdditionalSamples],
            'sample_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_sample_images' => ['sometimes', 'boolean'],
            'remove_cover_image' => ['sometimes', 'boolean'],
        ]);

        $oldCoverImage = $portfolio->cover_image_path;
        $oldSampleImagePaths = $portfolio->sample_image_paths ?? [];
        unset($data['cover_image']);
        unset($data['remove_cover_image']);
        unset($data['sample_images']);
        unset($data['remove_sample_images']);
        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $request->file('cover_image')->store('portfolios', 'public');
        } elseif ($request->boolean('remove_cover_image')) {
            $data['cover_image_path'] = null;
        }
        if ($request->hasFile('sample_images')) {
            $newSampleImagePaths = collect($request->file('sample_images'))
                ->map(fn ($image) => $image->store('portfolios/samples', 'public'))
                ->all();
            $data['sample_image_paths'] = $request->boolean('remove_sample_images')
                ? $newSampleImagePaths
                : [...$oldSampleImagePaths, ...$newSampleImagePaths];
        } elseif ($request->boolean('remove_sample_images')) {
            $data['sample_image_paths'] = [];
        }

        $portfolio->update($data);
        if ($oldCoverImage && $oldCoverImage !== $portfolio->cover_image_path) {
            Storage::disk('public')->delete($oldCoverImage);
        }
        $removedSampleImagePaths = array_values(array_diff($oldSampleImagePaths, $portfolio->sample_image_paths ?? []));
        if ($removedSampleImagePaths) {
            Storage::disk('public')->delete($removedSampleImagePaths);
        }

        ActivityLog::record("Memperbarui portofolio klien \"{$portfolio->client}\"", 'Portofolio');

        return back()->with('toast_success', "Portofolio \"{$portfolio->client}\" berhasil diperbarui.");
    }

    public function togglePublish(Portfolio $portfolio): RedirectResponse
    {
        $portfolio->update(['is_published' => !$portfolio->is_published]);
        $status = $portfolio->is_published ? 'Tayang' : 'Draf';
        ActivityLog::record("Mengubah status portofolio \"{$portfolio->client}\" menjadi {$status}", 'Portofolio');

        return back()->with('toast_info', "Portofolio \"{$portfolio->client}\" kini berstatus {$status}.");
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $client = $portfolio->client;
        if ($portfolio->cover_image_path) {
            Storage::disk('public')->delete($portfolio->cover_image_path);
        }
        Storage::disk('public')->delete($portfolio->sample_image_paths ?? []);
        $portfolio->delete();
        ActivityLog::record("Menghapus portofolio \"{$client}\"", 'Hapus');

        return back()->with('toast_info', "Portofolio \"{$client}\" berhasil dihapus.");
    }
}
