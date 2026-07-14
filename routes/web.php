<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\BackendController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;

// group controllers for frontend routes
Route::controller(FrontendController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/about', 'aboutUs')->name('about');
    Route::get('/products-services', 'productsServices')->name('products-services');
    Route::get('/products-services/air-freight', 'airFreight')->name('air-freight');
    Route::get('/track-shipments', 'trackShipments')->name('track-shipments');
    Route::post('/track-shipments/details', 'trackingDetails')->name('track-shipments.details');
    Route::post('/track-shipments/agent-details', 'agentTrackingDetails')->name('track-shipments.agent-details');
    Route::get('/careers', 'careers')->name('careers');
    Route::get('/contact', 'contactUs')->name('contact');
    Route::get('/our-global-gsas', 'ourGlobalGsas')->name('global-gsas');
});

// Frontend: Submit contact form
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1'); // Limit to 5 submissions per minute
// Route::get('/contact/email', [ContactController::class, 'email'])->name('contact.email');

// Frontend: Newsletter subscription
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Backend routes
Route::prefix('dashboard')->controller(BackendController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/sign-in', 'signIn')->name('backend.sign-in');
        Route::post('/sign-in', 'authenticate')->name('backend.sign-in.submit');

        Route::get('/sign-up', 'signUp')->name('backend.sign-up');
        Route::post('/sign-up', 'register')->name('backend.sign-up.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', 'dashboard')->name('backend.dashboard');
        Route::get('/profile', 'profile')->name('backend.profile');
        Route::get('/tables', 'tables')->name('backend.tables');
        Route::post('/logout', 'logout')->name('backend.logout');
    });

});

// Careers resource (backend, auth-protected)
Route::prefix('dashboard')->middleware(['auth'])->group(function () {
    Route::get('/careers', [CareerController::class, 'index'])->name('backend.careers.index');
    Route::get('/careers/create', [CareerController::class, 'create'])->name('backend.careers.create');
    Route::post('/careers', [CareerController::class, 'store'])->name('backend.careers.store');
    Route::patch('/careers/{career}/toggle-status', [CareerController::class, 'toggleStatus'])->name('backend.careers.toggle-status');
    Route::get('/careers/{career}/edit', [CareerController::class, 'edit'])->name('backend.careers.edit');
    Route::put('/careers/{career}', [CareerController::class, 'update'])->name('backend.careers.update');
    Route::delete('/careers/{career}', [CareerController::class, 'destroy'])->name('backend.careers.destroy');

    // Contact messages (backend)
    Route::get('/contacts', [ContactController::class, 'index'])->name('backend.contacts.index');
    Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('backend.contacts.show');
    Route::patch('/contacts/{contact}/toggle-status', [ContactController::class, 'toggleStatus'])->name('backend.contacts.toggle-status');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('backend.contacts.destroy');

    // Newsletter (backend)
    Route::get('/newsletters', [NewsletterController::class, 'index'])->name('backend.newsletters.index');
    Route::delete('/newsletters/{newsletter}', [NewsletterController::class, 'destroy'])->name('backend.newsletters.destroy');
    Route::get('/newsletters/export', [NewsletterController::class, 'export'])->name('backend.newsletters.export');
});

