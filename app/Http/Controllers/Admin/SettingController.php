<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allAsMap();
        $admins = User::orderBy('id')->get();

        return view('admin.settings.index', compact('settings', 'admins'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:180'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:60'],
            'work_hours' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],
            'default_lang' => ['required', 'in:ID,EN'],
        ]);

        foreach ($data as $key => $val) {
            SiteSetting::setValue($key, $val ?? '');
        }
        SiteSetting::setValue('enable_en', $request->boolean('enable_en'));

        ActivityLog::record('Memperbarui pengaturan global website & media sosial', 'Pengaturan');

        return back()->with('toast_success', 'Seluruh pengaturan website CV Natusi Solusindo berhasil disimpan!');
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $words = preg_split('/\s+/', trim($data['name']));
        $initials = strtoupper(substr($words[0] ?? 'A', 0, 1) . substr($words[1] ?? '', 0, 1));

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'initials' => $initials,
            'password' => Hash::make($data['password'] ?: 'password123'),
            'is_active' => true,
        ]);

        ActivityLog::record("Menambahkan akun admin baru untuk \"{$data['name']}\"", 'Pengaturan');

        return back()->with('toast_success', "Akun admin untuk \"{$data['name']}\" berhasil dibuat!");
    }
}
