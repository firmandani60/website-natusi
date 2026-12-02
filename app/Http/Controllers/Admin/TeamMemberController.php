<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            'initials' => ['required', 'string', 'max:3'],
            'role' => ['required', 'string', 'max:120'],
            'division' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
        ]);

        $member = TeamMember::create([
            ...$data,
            'initials' => strtoupper($data['initials']),
            'is_active' => true,
            'sort_order' => TeamMember::max('sort_order') + 1,
        ]);

        ActivityLog::record("Menambahkan anggota tim baru \"{$member->name}\" ({$member->role})", 'Tim');

        return back()->with('toast_success', "Anggota tim \"{$member->name}\" berhasil ditambahkan!");
    }

    public function update(Request $request, TeamMember $teamMember): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'initials' => ['required', 'string', 'max:3'],
            'role' => ['required', 'string', 'max:120'],
            'division' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
        ]);

        $teamMember->update([
            ...$data,
            'initials' => strtoupper($data['initials']),
        ]);

        ActivityLog::record("Memperbarui profil tim \"{$teamMember->name}\"", 'Tim');

        return back()->with('toast_success', "Profil \"{$teamMember->name}\" berhasil diperbarui.");
    }

    public function destroy(TeamMember $teamMember): RedirectResponse
    {
        $name = $teamMember->name;
        $teamMember->delete();
        ActivityLog::record("Menghapus anggota tim \"{$name}\"", 'Hapus');

        return back()->with('toast_info', "Anggota tim \"{$name}\" berhasil dihapus.");
    }
}
