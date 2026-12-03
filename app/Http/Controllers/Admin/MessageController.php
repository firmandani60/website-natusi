<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ConsultationMessage;
use App\Models\HomeAboutContent;
use App\Support\ContactSectionContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->input('tab') === 'section' ? 'section' : 'inbox';
        $statusFilter = $request->get('status', 'Semua');
        $messages = collect();
        $selected = null;

        if ($tab === 'inbox') {
            $query = ConsultationMessage::with('replies')->latest();
            if ($statusFilter !== 'Semua') {
                $query->where('status', $statusFilter);
            }

            $messages = $query->get();
            $selectedId = $request->get('selected');
            $selected = $selectedId
                ? ConsultationMessage::with('replies')->find($selectedId)
                : $messages->first();

            if ($selected && $selected->status === 'Belum Dibaca' && $selectedId) {
                $selected->update(['status' => 'Diproses']);
                $selected->refresh();
            }
        }

        $filters = ['Semua', 'Belum Dibaca', 'Diproses', 'Selesai'];
        $contactLocale = strtoupper($request->query('lang', 'ID'));
        if (! in_array($contactLocale, ['ID', 'EN'], true)) {
            $contactLocale = 'ID';
        }
        $contactSection = ContactSectionContent::forLocale(
            $contactLocale,
            HomeAboutContent::where('lang', $contactLocale)->first()
        );

        return view('admin.messages.index', compact('messages', 'selected', 'statusFilter', 'filters', 'tab', 'contactLocale', 'contactSection'));
    }

    public function updateSectionContent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'locale' => ['required', 'in:ID,EN'],
        ]);
        $locale = $data['locale'];

        $rules = [];
        foreach (array_keys(config("contact_section.{$locale}")) as $field) {
            $rules["contact_section.{$field}"] = [
                'required',
                'string',
                'max:' . ($field === 'description' ? 2000 : 180),
            ];
        }

        $data = $request->validate($rules);
        ContactSectionContent::saveLocale($locale, $data['contact_section']);

        ActivityLog::record('Memperbarui konten section Hubungi Kami landing page', 'Konsultasi');

        return redirect()->route('admin.messages.index', ['tab' => 'section', 'lang' => $locale])
            ->with('toast_success', 'Konten section Hubungi Kami berhasil diperbarui.');
    }

    public function updateStatus(Request $request, ConsultationMessage $message): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:Belum Dibaca,Diproses,Selesai'],
        ]);

        $message->update(['status' => $data['status']]);

        return redirect()->route('admin.messages.index', ['selected' => $message->id])
            ->with('toast_info', "Status pesan dari {$message->sender} diubah menjadi \"{$data['status']}\".");
    }

    public function reply(Request $request, ConsultationMessage $message): RedirectResponse
    {
        $data = $request->validate([
            'channel' => ['required', 'in:Email,WhatsApp'],
            'body' => ['required', 'string'],
        ]);

        $message->replies()->create([
            'replied_by' => Auth::user()?->name ?? 'Arif Rahkman Hadi',
            'channel' => $data['channel'],
            'body' => $data['body'],
        ]);

        if ($message->status === 'Belum Dibaca') {
            $message->update(['status' => 'Diproses']);
        }

        ActivityLog::record("Membalas konsultasi {$message->company} melalui {$data['channel']}", 'Konsultasi');

        return redirect()->route('admin.messages.index', ['selected' => $message->id])
            ->with('toast_success', "Balasan berhasil dikirim ke {$message->sender} via {$data['channel']}!");
    }
}
