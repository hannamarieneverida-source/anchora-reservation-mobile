
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\AnnouncementController;

// HOMEPAGE
Route::get('/', [CustomerBookingController::class, 'home'])
    ->name('customer.home');

// CUSTOMER BOOKING
Route::get('/book', [CustomerBookingController::class, 'create'])
    ->name('customer.booking');

Route::post('/book', [CustomerBookingController::class, 'store'])
    ->name('customer.booking.store');

// BOOKING CONFIRMATION
Route::get('/booking/confirmation/{reservation}', [
    CustomerBookingController::class,
    'confirmation'
])->name('customer.confirmation');

// ABOUT US
Route::view('/about', 'customer.pages.about')
    ->name('customer.about');

// COTTAGES
Route::view('/cottages', 'customer.pages.cottages')
    ->name('customer.cottages');

// ENTRANCE FEES
Route::view('/entrance-fees', 'customer.pages.entrance-fees')
    ->name('customer.entrance-fees');

// CONTACT
Route::view('/contact', 'customer.pages.contact')
    ->name('customer.contact');

// PUBLIC ANNOUNCEMENTS
Route::get('/news', [AnnouncementController::class, 'publicIndex'])
    ->name('customer.announcements');

Route::get('/news/{announcement}', [AnnouncementController::class, 'publicShow'])
    ->name('customer.announcements.show');

// RESERVATIONS CRUD
Route::resource('reservations', ReservationController::class);

// ADMIN ANNOUNCEMENTS CRUD
Route::resource('announcements', AnnouncementController::class)
    ->except(['show']);
