<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.partners.index', compact('partners'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'logos' => ['required', 'array', 'min:1'],
            'logos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $sortOrder = (Partner::max('sort_order') ?? -1) + 1;
        $uploadedCount = 0;
        foreach ($data['logos'] as $logo) {
            $path = $logo->store('partners', 'public');
            if (! $path) {
                throw new RuntimeException('Logo partner gagal disimpan.');
            }

            Partner::create([
                'logo_path' => $path,
                'sort_order' => $sortOrder + $uploadedCount,
            ]);
            $uploadedCount++;
        }

        ActivityLog::record("Menambahkan {$uploadedCount} logo partner", 'Partner');

        $message = $uploadedCount === 1
            ? 'Logo partner berhasil ditambahkan.'
            : "{$uploadedCount} logo partner berhasil ditambahkan.";

        return back()->with('toast_success', $message);
    }

    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $data = $request->validate([
            'logo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
        $oldPath = $partner->logo_path;
        $newPath = $data['logo']->store('partners', 'public');
        if (! $newPath) {
            throw new RuntimeException('Logo partner gagal disimpan.');
        }

        $partner->update(['logo_path' => $newPath]);
        Storage::disk('public')->delete($oldPath);
        ActivityLog::record('Memperbarui logo partner', 'Partner');

        return back()->with('toast_success', 'Logo partner berhasil diperbarui.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $path = $partner->logo_path;
        $partner->delete();
        Storage::disk('public')->delete($path);
        ActivityLog::record('Menghapus logo partner', 'Partner');

        return back()->with('toast_info', 'Logo partner berhasil dihapus.');
    }
}
