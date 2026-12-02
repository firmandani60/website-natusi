<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ConsultationMessage;
use App\Models\EduApplicant;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $chartRange = $request->get('range', '6m');
        $unreadMsgs = ConsultationMessage::where('status', 'Belum Dibaca')->count();
        $totalApplicants = EduApplicant::count();
        $totalPortfolios = Portfolio::count();
        $activePortfolios = Portfolio::where('is_published', true)->count();

        $activities = ActivityLog::latest()->take(8)->get();
        $latestMessages = ConsultationMessage::latest()->take(6)->get();

        $chartData = $chartRange === '1y'
            ? [
                'labels' => ['Des', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov'],
                'visitors' => [11200, 12800, 13900, 15400, 14900, 16800, 17400, 18900, 19600, 21020, 22450, 24890],
                'leads' => [14, 18, 19, 23, 21, 25, 24, 29, 31, 33, 35, 38],
            ]
            : [
                'labels' => ['Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov'],
                'visitors' => [17400, 18900, 19600, 21020, 22450, 24890],
                'leads' => [24, 29, 31, 33, 35, 38],
            ];

        return view('admin.dashboard.index', compact(
            'chartRange',
            'chartData',
            'unreadMsgs',
            'totalApplicants',
            'totalPortfolios',
            'activePortfolios',
            'activities',
            'latestMessages'
        ));
    }
}
