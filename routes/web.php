<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminInquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/contact', [InquiryController::class, 'create'])->name('contact.create');
Route::get('/request-quote', [InquiryController::class, 'create'])->name('quote.create');
Route::post('/request-quote', [InquiryController::class, 'store'])->name('quote.store');
Route::get('/request-quote/confirmation/{referenceCode}', [InquiryController::class, 'confirmation'])->name('contact.confirmation');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminInquiryController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminInquiryController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminInquiryController::class, 'logout'])->name('logout');
    Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/export', [AdminInquiryController::class, 'export'])->name('inquiries.export');
    Route::patch('/inquiries/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');
    Route::delete('/inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');
});
