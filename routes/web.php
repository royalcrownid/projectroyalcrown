<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingWebsiteController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/history', [HomeController::class, 'history'])->name('page.history');
Route::get('/product', [HomeController::class, 'catalogue'])->name('page.product');
Route::get('/catalogue', [HomeController::class, 'catalogue'])->name('page.catalogue');
Route::get('/partnership', [HomeController::class, 'partnership'])->name('page.partnership');
Route::get('/project-consulting', [HomeController::class, 'projectConsulting'])->name('page.project-consulting');
Route::get('/product/{slug}', [HomeController::class, 'productShow'])->name('product.show');

Route::get('/contact', [ContactController::class, 'index'])->name('page.contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

use App\Http\Controllers\BlogController;
Route::get('/blog', [BlogController::class, 'index'])->name('page.blog');
Route::get('/blog/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');


use App\Http\Controllers\CareerController;
Route::get('/careers', [CareerController::class, 'index'])->name('page.careers');
Route::get('/careers/{slug}', [CareerController::class, 'show'])->name('career.show');

use App\Http\Controllers\StaffController;
use App\Http\Controllers\Staff\CategoryController;
use App\Http\Controllers\Staff\ArticlePostController;
use App\Http\Controllers\Staff\CareerPostController;
use App\Http\Controllers\Staff\CategoryCareerController;
use App\Http\Controllers\Staff\ProjectController;
use App\Http\Controllers\Staff\DataProductController;
use App\Http\Controllers\Staff\SertifikasiPipeController;
use App\Http\Controllers\Staff\CountPipeController;

Route::middleware(['auth'])->group(function () {
    // ImageKit upload authentication is available to any signed-in user.
    Route::get('/imagekit/auth', [\App\Http\Controllers\ImageKitAuthController::class, 'auth'])->name('imagekit.auth');

    // Admin-only area.
    Route::middleware('role:Admin')->group(function () {
        Route::get('/admin', function () {
            return redirect()->route('admin.dashboard');
        });
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        Route::resource('/admin/users', UserController::class);

        Route::get('/admin/settings', [SettingWebsiteController::class, 'index'])->name('settings.index');
        Route::put('/admin/settings', [SettingWebsiteController::class, 'update'])->name('settings.update');

        // Sitemap & Page Generator
        Route::post('/admin/generate-sitemap', [\App\Http\Controllers\SiteGeneratorController::class, 'generate'])->name('admin.generate_sitemap');
    });

    // Content management is available to Admins and Staff.
    Route::middleware('role:Admin,Staff')->group(function () {
        Route::get('/staff', function () {
            return redirect()->route('staff.dashboard');
        });
        Route::get('/staff/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');

        Route::resource('/staff/blog/category', CategoryController::class, ['names' => 'staff.blog.category']);
        Route::resource('/staff/blog/article', ArticlePostController::class, ['names' => 'staff.blog.article']);
        Route::resource('/staff/karir', CareerPostController::class, ['names' => 'staff.karir']);
        Route::resource('/staff/kategori-karir', CategoryCareerController::class, ['names' => 'staff.kategori-karir']);
        Route::resource('/staff/project', ProjectController::class, ['names' => 'staff.project']);
        Route::resource('/staff/produk', DataProductController::class, ['names' => 'staff.produk']);
        Route::resource('/staff/sertifikasi', SertifikasiPipeController::class, ['names' => 'staff.sertifikasi']);
        Route::resource('/staff/count-pipe', CountPipeController::class, ['names' => 'staff.count_pipe']);
        Route::resource('/staff/contact', \App\Http\Controllers\Staff\DataContactController::class, ['names' => 'staff.contact']);
    });
});

Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:6,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
