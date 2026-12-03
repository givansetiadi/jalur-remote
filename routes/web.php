<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\PathController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\VacancyController;
use Illuminate\Support\Facades\Route;

// ---------- Situs publik ----------
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/cek-loker-palsu', [SiteController::class, 'scamCheck'])->name('scam-check');
Route::view('/review-cv', 'site.review-cv')->name('review-cv');
Route::post('/gabung', [SiteController::class, 'subscribe'])->middleware('throttle:5,1')->name('subscribe');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');

Route::get('/loker', [VacancyController::class, 'index'])->name('vacancies.index');
Route::get('/loker/{vacancy}', [VacancyController::class, 'show'])->name('vacancies.show');
Route::get('/loker/{vacancy}/lamar', [VacancyController::class, 'apply'])->name('vacancies.apply');

Route::get('/belajar', [PostController::class, 'index'])->name('posts.index');
Route::get('/belajar/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('/jalur', [PathController::class, 'index'])->name('paths.index');
Route::get('/jalur/{learningPath}', [PathController::class, 'show'])->name('paths.show');

Route::get('/lapak', [ProductController::class, 'index'])->name('products.index');
Route::get('/lapak/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/lapak/{product}/beli', [ProductController::class, 'buy'])->name('products.buy');

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('posts', Admin\PostController::class)->except('show');
        Route::resource('vacancies', Admin\VacancyController::class)->except('show');
        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::resource('paths', Admin\PathController::class)->except('show');
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show');
        Route::get('roadmap', [Admin\RoadmapController::class, 'index'])->name('roadmap.index');
        Route::get('roadmap/{step}', [Admin\RoadmapController::class, 'edit'])->name('roadmap.edit');
        Route::put('roadmap/{step}', [Admin\RoadmapController::class, 'update'])->name('roadmap.update');

        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('subscribers', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('subscribers/export', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('subscribers/{subscriber}', [Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');
    });
});
