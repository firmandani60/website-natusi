<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ConsultationMessage;
use App\Models\EduApplicant;
use App\Models\Portfolio;
use App\Models\WebsiteVisit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function systemStatus(): JsonResponse
    {
        DB::connection()->select('SELECT 1');

        return response()->json([
            'status' => 'online',
            'checked_at' => now()->toIso8601String(),
        ])->header('Cache-Control', 'no-store, private');
    }

    public function index(Request $request): View
    {
        $chartRange = $request->get('range', '6m');
        $unreadMsgs = ConsultationMessage::where('status', 'Belum Dibaca')->count();
        $totalApplicants = EduApplicant::count();
        $totalPortfolios = Portfolio::count();
        $activePortfolios = Portfolio::where('is_published', true)->count();

        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $previousPeriodStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $previousPeriodEnd = $now->copy()->subMonthNoOverflow();

        $visitorsThisMonth = WebsiteVisit::whereBetween('created_at', [$monthStart, $now])
            ->distinct('session_id')
            ->count('session_id');
        $visitorsPreviousPeriod = WebsiteVisit::whereBetween('created_at', [$previousPeriodStart, $previousPeriodEnd])
            ->distinct('session_id')
            ->count('session_id');
        $visitorGrowth = $visitorsPreviousPeriod > 0
            ? round((($visitorsThisMonth - $visitorsPreviousPeriod) / $visitorsPreviousPeriod) * 100, 1)
            : null;

        $newConsultationsThisMonth = ConsultationMessage::where('created_at', '>=', $monthStart)->count();
        $newApplicantsThisMonth = EduApplicant::where('created_at', '>=', $monthStart)->count();
        $activeApplicants = EduApplicant::whereIn('status', ['Baru', 'Wawancara'])->count();

        $activities = ActivityLog::latest()->take(8)->get();
        $latestMessages = ConsultationMessage::latest()->take(6)->get();

        $monthCount = $chartRange === '1y' ? 12 : 6;
        $chartLabels = [];
        $chartVisitors = [];
        $chartMessages = [];

        for ($i = $monthCount - 1; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i)->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            $chartLabels[] = $month->translatedFormat('M');
            $chartVisitors[] = WebsiteVisit::whereBetween('created_at', [$month, $monthEnd])
                ->distinct('session_id')
                ->count('session_id');
            $chartMessages[] = ConsultationMessage::whereBetween('created_at', [$month, $monthEnd])->count();
        }

        $chartData = [
            'labels' => $chartLabels,
            'visitors' => $chartVisitors,
            'messages' => $chartMessages,
        ];

        return view('admin.dashboard.index', compact(
            'chartRange',
            'chartData',
            'unreadMsgs',
            'totalApplicants',
            'totalPortfolios',
            'activePortfolios',
            'activities',
            'latestMessages',
            'visitorsThisMonth',
            'visitorsPreviousPeriod',
            'visitorGrowth',
            'newConsultationsThisMonth',
            'newApplicantsThisMonth',
            'activeApplicants'
        ));
    }
}
