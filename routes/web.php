<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\GlobalSearchController;
use App\Http\Controllers\Admin\HomeAboutController;
use App\Http\Controllers\Admin\LegalDocumentController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// ============================================================
// HALAMAN PUBLIK WEBSITE CV NATUSI
// ============================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/kontak', [HomeController::class, 'sendContact'])->name('contact.send');
Route::post('/edukasi/daftar', [HomeController::class, 'registerEducation'])->name('education.register');

// ============================================================
// PANEL ADMIN CMS (/admin)
// ============================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    // Protected Admin CMS Routes
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Global Search, Language Switcher & Notifications
        Route::get('/global-search', [GlobalSearchController::class, 'search'])->name('global-search');
        Route::get('/switch-lang/{lang}', [GlobalSearchController::class, 'switchLang'])->name('switch-lang');
        Route::post('/notifications/read-all', [GlobalSearchController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
        Route::get('/notifications/{notification}/open', [GlobalSearchController::class, 'openNotification'])->name('notifications.open');

        // 1. Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // 2. Beranda & Tentang Kami
        Route::get('/beranda-tentang', [HomeAboutController::class, 'index'])->name('home-about.index');
        Route::put('/beranda-tentang/{lang}', [HomeAboutController::class, 'update'])->name('home-about.update');

        // 3. Layanan IT
        Route::get('/layanan-it', [ServiceController::class, 'index'])->name('services.index');
        Route::post('/layanan-it', [ServiceController::class, 'store'])->name('services.store');
        Route::put('/layanan-it/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::patch('/layanan-it/{service}/toggle', [ServiceController::class, 'toggle'])->name('services.toggle');
        Route::delete('/layanan-it/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        // 4. Portofolio & Klien
        Route::get('/portofolio', [PortfolioController::class, 'index'])->name('portfolio.index');
        Route::post('/portofolio', [PortfolioController::class, 'store'])->name('portfolio.store');
        Route::put('/portofolio/{portfolio}', [PortfolioController::class, 'update'])->name('portfolio.update');
        Route::patch('/portofolio/{portfolio}/toggle', [PortfolioController::class, 'togglePublish'])->name('portfolio.toggle');
        Route::delete('/portofolio/{portfolio}', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');

        // 5. Tim & Struktur
        Route::get('/tim', [TeamMemberController::class, 'index'])->name('team.index');
        Route::post('/tim', [TeamMemberController::class, 'store'])->name('team.store');
        Route::put('/tim/{teamMember}', [TeamMemberController::class, 'update'])->name('team.update');
        Route::delete('/tim/{teamMember}', [TeamMemberController::class, 'destroy'])->name('team.destroy');

        // 6. Dokumen Legalitas
        Route::get('/legalitas', [LegalDocumentController::class, 'index'])->name('legal.index');
        Route::post('/legalitas', [LegalDocumentController::class, 'store'])->name('legal.store');
        Route::patch('/legalitas/{legalDocument}/toggle', [LegalDocumentController::class, 'toggleVisibility'])->name('legal.toggle');
        Route::get('/legalitas/{legalDocument}/download', [LegalDocumentController::class, 'download'])->name('legal.download');

        // 7. Edukasi (Magang & BootCamp)
        Route::get('/edukasi', [EducationController::class, 'index'])->name('education.index');
        Route::post('/edukasi/pendaftar', [EducationController::class, 'storeApplicant'])->name('education.applicants.store');
        Route::patch('/edukasi/pendaftar/{applicant}/status', [EducationController::class, 'updateApplicantStatus'])->name('education.applicants.status');
        Route::put('/edukasi/kurikulum', [EducationController::class, 'updateSteps'])->name('education.steps.update');

        // 8. Karier & Lowongan
        Route::get('/karier', [CareerController::class, 'index'])->name('careers.index');
        Route::post('/karier', [CareerController::class, 'store'])->name('careers.store');
        Route::put('/karier/{job}', [CareerController::class, 'update'])->name('careers.update');
        Route::patch('/karier/{job}/toggle', [CareerController::class, 'toggle'])->name('careers.toggle');
        Route::delete('/karier/{job}', [CareerController::class, 'destroy'])->name('careers.destroy');

        // 9. Pesan & Konsultasi
        Route::get('/pesan', [MessageController::class, 'index'])->name('messages.index');
        Route::patch('/pesan/{message}/status', [MessageController::class, 'updateStatus'])->name('messages.status');
        Route::post('/pesan/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');

        // 10. Pengaturan Website
        Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/pengaturan/admin', [SettingController::class, 'storeAdmin'])->name('settings.admins.store');
    });
});
