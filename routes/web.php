<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\SeminarController as AdminSeminarController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SeminarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;

// Halaman publik tamu: cache 60 dtk (file store) — lihat CachePublicPage.
Route::middleware('cache.public')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/profil', ProfileController::class)->name('profile');
    Route::get('/program-studi', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('/program-studi/{slug}', [ProgramController::class, 'show'])->name('programs.show');
    Route::get('/fasilitas', FacilityController::class)->name('facilities.index');
    Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
    Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
    Route::get('/seminar', [SeminarController::class, 'index'])->name('seminars.index');
    Route::get('/seminar/{slug}', [SeminarController::class, 'show'])->name('seminars.show');
    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');
    Route::get('/kontak', [ContactController::class, 'show'])->name('contact.show');
});
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

// Autentikasi CMS (tanpa registrasi publik)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
    Route::get('/lupa-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// CMS
Route::middleware('auth')->prefix('cms')->name('cms.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('seminars', AdminSeminarController::class)->except(['show']);
    Route::resource('news', AdminNewsController::class)->except(['show']);
    Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
    Route::resource('programs', AdminProgramController::class)->except(['show']);

    Route::middleware('role:admin')->group(function () {
        Route::resource('facilities', AdminFacilityController::class)->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::get('/pesan-kontak', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::patch('/pesan-kontak/{contactMessage}/toggle-read', [AdminContactMessageController::class, 'toggleRead'])->name('contact-messages.toggle-read');
        Route::delete('/pesan-kontak/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
        Route::get('/pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
    });

    Route::get('/profil-saya', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil-saya', [AdminProfileController::class, 'update'])->name('profile.update');
});
