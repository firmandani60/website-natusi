<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ConsultationMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->get('status', 'Semua');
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

        $filters = ['Semua', 'Belum Dibaca', 'Diproses', 'Selesai'];

        return view('admin.messages.index', compact('messages', 'selected', 'statusFilter', 'filters'));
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
