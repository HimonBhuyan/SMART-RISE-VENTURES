<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminInquiryController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\AdminSectorController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/contact', [InquiryController::class, 'create'])->name('contact.create');
Route::get('/request-quote', [InquiryController::class, 'create'])->name('quote.create');
Route::post('/request-quote', [InquiryController::class, 'store'])->name('quote.store');
Route::get('/request-quote/confirmation/{referenceCode}', [InquiryController::class, 'confirmation'])->name('contact.confirmation');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminInquiryController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminInquiryController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function (): void {
        Route::post('/logout', [AdminInquiryController::class, 'logout'])->name('logout');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');

        Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/create', [AdminInquiryController::class, 'create'])->name('inquiries.create');
        Route::post('/inquiries', [AdminInquiryController::class, 'store'])->name('inquiries.store');
        Route::get('/inquiries/export', [AdminInquiryController::class, 'export'])->name('inquiries.export');
        Route::post('/inquiries/bulk', [AdminInquiryController::class, 'bulk'])->name('inquiries.bulk');
        Route::get('/inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('/inquiries/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');
        Route::delete('/inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('/services', [AdminServiceController::class, 'index'])->name('services.index');
        Route::get('/services/create', [AdminServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [AdminServiceController::class, 'store'])->name('services.store');
        Route::get('/services/{service}/edit', [AdminServiceController::class, 'edit'])->name('services.edit');
        Route::patch('/services/{service}', [AdminServiceController::class, 'update'])->name('services.update');
        Route::patch('/services/{service}/toggle-featured', [AdminServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
        Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');

        Route::get('/sectors', [AdminSectorController::class, 'index'])->name('sectors.index');
        Route::get('/sectors/create', [AdminSectorController::class, 'create'])->name('sectors.create');
        Route::post('/sectors', [AdminSectorController::class, 'store'])->name('sectors.store');
        Route::get('/sectors/{sector}/edit', [AdminSectorController::class, 'edit'])->name('sectors.edit');
        Route::patch('/sectors/{sector}', [AdminSectorController::class, 'update'])->name('sectors.update');
        Route::delete('/sectors/{sector}', [AdminSectorController::class, 'destroy'])->name('sectors.destroy');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/toggle', [AdminReviewController::class, 'toggleApproval'])->name('reviews.toggle');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    });
});
