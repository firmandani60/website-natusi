<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            'category' => ['required', 'string', 'max:50'],
            'project_title' => ['required', 'string', 'max:255'],
            'tech' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:10'],
            'summary' => ['required', 'string'],
        ]);

        $accents = ['from-blue-600 to-indigo-700', 'from-natusi-navy to-blue-600', 'from-cyan-600 to-blue-700', 'from-emerald-600 to-teal-700'];

        $portfolio = Portfolio::create([
            ...$data,
            'accent' => $accents[array_rand($accents)],
            'is_published' => true,
        ]);

        ActivityLog::record("Menambahkan proyek portofolio baru \"{$portfolio->client}\"", 'Portofolio');

        return back()->with('toast_success', "Portofolio \"{$portfolio->client}\" berhasil ditambahkan!");
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $request->validate([
            'client' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'project_title' => ['required', 'string', 'max:255'],
            'tech' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:10'],
            'summary' => ['required', 'string'],
        ]);

        $portfolio->update($data);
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
        $portfolio->delete();
        ActivityLog::record("Menghapus portofolio \"{$client}\"", 'Hapus');

        return back()->with('toast_info', "Portofolio \"{$client}\" berhasil dihapus.");
    }
}
