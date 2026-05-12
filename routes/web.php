<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/vehicles', [HomeController::class, 'vehicles'])->name('vehicles');
Route::get('/tours', [HomeController::class, 'tours'])->name('tours');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::post('/contact/send', [BookingController::class, 'sendContact'])->name('contact.send');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function() {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Site Settings
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::post('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

    // Vehicles CRUD
    Route::get('/vehicles', [DashboardController::class, 'vehicles'])->name('vehicles');
    Route::get('/vehicles/create', [DashboardController::class, 'createVehicle'])->name('vehicles.create');
    Route::post('/vehicles/store', [DashboardController::class, 'storeVehicle'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}/edit', [DashboardController::class, 'editVehicle'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [DashboardController::class, 'updateVehicle'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [DashboardController::class, 'deleteVehicle'])->name('vehicles.delete');
    
    // Tours CRUD
    Route::get('/tours', [DashboardController::class, 'tours'])->name('tours');
    Route::get('/tours/create', [DashboardController::class, 'createTour'])->name('tours.create');
    Route::post('/tours/store', [DashboardController::class, 'storeTour'])->name('tours.store');
    Route::get('/tours/{tour}/edit', [DashboardController::class, 'editTour'])->name('tours.edit');
    Route::put('/tours/{tour}', [DashboardController::class, 'updateTour'])->name('tours.update');
    Route::delete('/tours/{tour}', [DashboardController::class, 'deleteTour'])->name('tours.delete');

    // Bookings & Messages
    Route::get('/bookings', [DashboardController::class, 'bookings'])->name('bookings');
    Route::put('/bookings/{booking}/status', [DashboardController::class, 'updateBookingStatus'])->name('bookings.status');
    Route::delete('/bookings/{booking}', [DashboardController::class, 'deleteBooking'])->name('bookings.delete');
    
    Route::get('/messages', [DashboardController::class, 'messages'])->name('messages');
    Route::delete('/messages/{message}', [DashboardController::class, 'deleteMessage'])->name('messages.delete');
});
