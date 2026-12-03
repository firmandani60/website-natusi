<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function index(): View
    {
        $team = TeamMember::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.team.index', compact('team'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:120'],
            'division' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('team-members', 'public');
            if (! $imagePath) {
                throw new RuntimeException('Foto anggota tim gagal disimpan.');
            }
        }
        $member = TeamMember::create([
            'name' => $data['name'],
            'role' => $data['role'],
            'division' => $data['division'],
            'email' => $data['email'] ?? '',
            'initials' => '',
            'image_path' => $imagePath,
            'is_active' => $data['is_active'] ?? true,
            'sort_order' => TeamMember::max('sort_order') + 1,
        ]);

        ActivityLog::record("Menambahkan anggota tim baru \"{$member->name}\" ({$member->role})", 'Tim');

        return back()->with('toast_success', "Anggota tim \"{$member->name}\" berhasil ditambahkan!");
    }

    public function update(Request $request, TeamMember $teamMember): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:120'],
            'division' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_image' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $oldImage = $teamMember->image_path;
        if ($request->hasFile('image')) {
            $teamMember->image_path = $request->file('image')->store('team-members', 'public');
            if (! $teamMember->image_path) {
                throw new RuntimeException('Foto anggota tim gagal disimpan.');
            }
        } elseif ($request->boolean('remove_image')) {
            $teamMember->image_path = null;
        }

        $teamMember->update([
            'name' => $data['name'],
            'role' => $data['role'],
            'division' => $data['division'],
            'email' => $data['email'] ?? '',
            'image_path' => $teamMember->image_path,
            'is_active' => $data['is_active'] ?? false,
        ]);

        if ($oldImage && $oldImage !== $teamMember->image_path) {
            Storage::disk('public')->delete($oldImage);
        }

        ActivityLog::record("Memperbarui profil tim \"{$teamMember->name}\"", 'Tim');

        return back()->with('toast_success', "Profil \"{$teamMember->name}\" berhasil diperbarui.");
    }

    public function destroy(TeamMember $teamMember): RedirectResponse
    {
        $name = $teamMember->name;
        $imagePath = $teamMember->image_path;
        $teamMember->delete();
        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }
        ActivityLog::record("Menghapus anggota tim \"{$name}\"", 'Hapus');

        return back()->with('toast_info', "Anggota tim \"{$name}\" berhasil dihapus.");
    }
}
