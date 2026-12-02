<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\ConsultationMessage;
use App\Models\EduApplicant;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->get('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $results = [];

        foreach (Service::where('title', 'like', "%{$q}%")->take(3)->get() as $s) {
            $results[] = [
                'type' => 'Layanan IT',
                'title' => $s->title,
                'sub' => implode(', ', $s->items ?? []),
                'url' => route('admin.services.index'),
                'icon' => 'layers',
            ];
        }

        foreach (Portfolio::where('client', 'like', "%{$q}%")->orWhere('project_title', 'like', "%{$q}%")->take(3)->get() as $p) {
            $results[] = [
                'type' => 'Portofolio',
                'title' => $p->client,
                'sub' => $p->project_title,
                'url' => route('admin.portfolio.index'),
                'icon' => 'briefcase',
            ];
        }

        foreach (TeamMember::where('name', 'like', "%{$q}%")->orWhere('role', 'like', "%{$q}%")->take(3)->get() as $t) {
            $results[] = [
                'type' => 'Tim',
                'title' => $t->name,
                'sub' => $t->role,
                'url' => route('admin.team.index'),
                'icon' => 'users',
            ];
        }

        foreach (EduApplicant::where('name', 'like', "%{$q}%")->orWhere('program', 'like', "%{$q}%")->take(3)->get() as $a) {
            $results[] = [
                'type' => 'Edukasi',
                'title' => $a->name,
                'sub' => "{$a->program} • {$a->status}",
                'url' => route('admin.education.index'),
                'icon' => 'graduation-cap',
            ];
        }

        foreach (ConsultationMessage::where('sender', 'like', "%{$q}%")->orWhere('company', 'like', "%{$q}%")->orWhere('subject', 'like', "%{$q}%")->take(3)->get() as $m) {
            $results[] = [
                'type' => 'Pesan',
                'title' => "{$m->sender} ({$m->company})",
                'sub' => $m->subject,
                'url' => route('admin.messages.index', ['selected' => $m->id]),
                'icon' => 'mail',
            ];
        }

        return response()->json(array_slice($results, 0, 8));
    }

    public function switchLang(string $lang): RedirectResponse
    {
        $lang = strtoupper($lang) === 'EN' ? 'EN' : 'ID';
        session(['cms_lang' => $lang]);

        return back()->with('toast_info', 'Bahasa editor konten beralih ke ' . ($lang === 'ID' ? 'Bahasa Indonesia (ID)' : 'English (EN)') . '.');
    }

    public function markAllNotificationsRead(): RedirectResponse
    {
        AdminNotification::where('is_unread', true)->update(['is_unread' => false]);
        return back()->with('toast_success', 'Semua notifikasi telah ditandai dibaca.');
    }

    public function openNotification(AdminNotification $notification): RedirectResponse
    {
        $notification->update(['is_unread' => false]);
        return redirect()->route($notification->target_route);
    }
}
