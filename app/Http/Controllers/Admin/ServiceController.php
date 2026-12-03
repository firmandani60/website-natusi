<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('sort_order')->orderBy('id')->get();
        $activeCount = $services->where('is_active', true)->count();

        return view('admin.services.index', compact('services', 'activeCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'title_en' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'icon' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'items_csv' => ['required', 'string'],
            'items_en_csv' => ['nullable', 'string', 'max:2000'],
        ]);

        $items = array_values(array_filter(array_map('trim', explode(',', $data['items_csv']))));
        $itemsEn = array_values(array_filter(array_map('trim', explode(',', $data['items_en_csv'] ?? ''))));

        $service = Service::create([
            'title' => $data['title'],
            'title_en' => $data['title_en'] ?? null,
            'category' => strtoupper($data['category']),
            'icon' => $data['icon'],
            'description' => $data['description'],
            'description_en' => $data['description_en'] ?? null,
            'items' => $items,
            'items_en' => $itemsEn,
            'is_active' => true,
            'sort_order' => Service::max('sort_order') + 1,
        ]);

        ActivityLog::record("Menambahkan layanan baru \"{$service->title}\"", 'Layanan IT');

        return back()->with('toast_success', "Layanan baru \"{$service->title}\" berhasil ditambahkan!");
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'title_en' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'icon' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'items_csv' => ['required', 'string'],
            'items_en_csv' => ['nullable', 'string', 'max:2000'],
        ]);

        $items = array_values(array_filter(array_map('trim', explode(',', $data['items_csv']))));
        $itemsEn = array_values(array_filter(array_map('trim', explode(',', $data['items_en_csv'] ?? ''))));

        $service->update([
            'title' => $data['title'],
            'title_en' => $data['title_en'] ?? null,
            'category' => strtoupper($data['category']),
            'icon' => $data['icon'],
            'description' => $data['description'],
            'description_en' => $data['description_en'] ?? null,
            'items' => $items,
            'items_en' => $itemsEn,
        ]);

        ActivityLog::record("Memperbarui layanan \"{$service->title}\"", 'Layanan IT');

        return back()->with('toast_success', "Layanan \"{$service->title}\" berhasil diperbarui.");
    }

    public function toggle(Service $service): RedirectResponse
    {
        $service->update(['is_active' => !$service->is_active]);
        $statusText = $service->is_active ? 'Mengaktifkan' : 'Menonaktifkan';
        ActivityLog::record("{$statusText} layanan \"{$service->title}\"", 'Layanan IT');

        return back()->with('toast_info', "Layanan \"{$service->title}\" kini " . ($service->is_active ? 'tampil di website.' : 'disembunyikan.'));
    }

    public function destroy(Service $service): RedirectResponse
    {
        $title = $service->title;
        $service->delete();
        ActivityLog::record("Menghapus layanan \"{$title}\"", 'Hapus');

        return back()->with('toast_info', "\"{$title}\" berhasil dihapus dari sistem.");
    }
}
