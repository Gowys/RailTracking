<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShipmentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StationController;
use App\Http\Controllers\TrainController;

Route::get('/', [HomeController::class, 'index'])->name('welcome');




// Route untuk menampilkan form home
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Route untuk menyimpan data dari form home
Route::post('/home', [HomeController::class, 'store']);

// Route untuk dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

// Route untuk menampilkan halaman tracking
Route::get('/tracking/{trainNumber}', [TrainController::class, 'showTracking'])->name('tracking');
Route::get('/tracking/resi/{transactionNumber}', [ShipmentController::class, 'show'])->name('shipment.show');

// Route untuk menampilkan stasiun
Route::get('/stations', [StationController::class, 'index'])->name('stations');
Route::get('/api/stations', [StationController::class, 'data'])->name('api.stations');

Route::get('/api/train/route/{trainNumber}', [TrainController::class, 'getRoute'])->name('api.train.route');
Route::get('/api/train/location/{trainNumber}', [TrainController::class, 'getLocation'])->middleware('throttle:30,1')->name('api.train.location');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/trains', [AdminController::class, 'trains'])->name('trains');
    Route::patch('/trains/{trainNumber}', [AdminController::class, 'updateTrain'])->name('trains.update');
    Route::get('/stations', [AdminController::class, 'stations'])->name('stations');
    Route::get('/shipments', [AdminController::class, 'shipments'])->name('shipments');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
