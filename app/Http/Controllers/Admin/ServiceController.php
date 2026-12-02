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
            'category' => ['required', 'string', 'max:50'],
            'icon' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'items_csv' => ['required', 'string'],
        ]);

        $items = array_values(array_filter(array_map('trim', explode(',', $data['items_csv']))));

        $service = Service::create([
            'title' => $data['title'],
            'category' => strtoupper($data['category']),
            'icon' => $data['icon'],
            'description' => $data['description'],
            'items' => $items,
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
            'category' => ['required', 'string', 'max:50'],
            'icon' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'items_csv' => ['required', 'string'],
        ]);

        $items = array_values(array_filter(array_map('trim', explode(',', $data['items_csv']))));

        $service->update([
            'title' => $data['title'],
            'category' => strtoupper($data['category']),
            'icon' => $data['icon'],
            'description' => $data['description'],
            'items' => $items,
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
