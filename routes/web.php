<?php

use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\PublicContentController;
use Illuminate\Support\Facades\Route;


// Halaman pelanggan, bisa dibuka tanpa login.
// Halaman publik.
Route::get('/', [PublicContentController::class, 'home'])->name('home');

Route::view('/tentang-kami', 'public.about')
    ->name('public.about');

Route::get('/perlengkapan', [PublicContentController::class, 'catalog'])
    ->name('public.catalog');

Route::get('/perlengkapan/{slug}', [PublicContentController::class, 'product'])->name('public.product');

Route::get('/dokumentasi', [PublicContentController::class, 'projects'])
    ->name('public.projects');

Route::get('/testimoni', [PublicContentController::class, 'testimonials'])
    ->name('public.testimonials');

Route::post('/testimoni', [PublicContentController::class, 'submitTestimonial'])
    ->middleware('throttle:5,1')
    ->name('public.testimonials.submit');

Route::view('/kontak', 'public.contact')
    ->name('public.contact');


// Halaman pengelolaan, wajib login.
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/profil-kontak', [CompanyProfileController::class, 'edit'])
            ->name('company-profile.edit');

        Route::patch('/profil-kontak', [CompanyProfileController::class, 'update'])
            ->name('company-profile.update');

        Route::resource('categories', CategoryController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('products', ProductController::class)
            ->except('show');

        Route::resource('projects', ProjectController::class)
            ->parameters(['projects' => 'entry'])->except('show');

        Route::resource('testimonials', TestimonialController::class)
            ->parameters(['testimonials' => 'entry'])->except('show');
    });

require __DIR__ . '/auth.php';
