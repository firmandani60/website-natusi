<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\ConsultationMessage;
use App\Models\EduApplicant;
use App\Models\HomeAboutContent;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('admin.layouts.app', function ($view) {
            $cmsLang = session('cms_lang', 'ID');

            $unreadMsgCount = Schema::hasTable('consultation_messages')
                ? ConsultationMessage::where('status', 'Belum Dibaca')->count()
                : 0;

            $newEduCount = Schema::hasTable('edu_applicants')
                ? EduApplicant::where('status', 'Baru')->count()
                : 0;

            $notifications = Schema::hasTable('admin_notifications')
                ? AdminNotification::latest()->take(6)->get()
                : collect();

            $previewHome = Schema::hasTable('home_about_contents')
                ? HomeAboutContent::where('lang', $cmsLang)->first()
                : null;

            $previewServices = Schema::hasTable('services')
                ? Service::where('is_active', true)->orderBy('sort_order')->get()
                : collect();

            $siteSettings = Schema::hasTable('site_settings')
                ? SiteSetting::allAsMap()
                : [];

            $view->with(compact(
                'cmsLang',
                'unreadMsgCount',
                'newEduCount',
                'notifications',
                'previewHome',
                'previewServices',
                'siteSettings'
            ));
        });
    }
}
