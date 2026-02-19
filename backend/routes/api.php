<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Public barang routes (catalog)
Route::prefix('barangs')->group(function () {
    Route::get('/', [BarangController::class, 'index']);
    Route::get('/{id}', [BarangController::class, 'show']);
    Route::get('/{id}/reviews', [BarangController::class, 'getReviews']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Profile routes
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::post('/toggle-seller-status', [ProfileController::class, 'toggleSellerStatus']);
        Route::post('/change-password', [ProfileController::class, 'changePassword']);
    });

    // Transaksi routes
    Route::prefix('transaksis')->group(function () {
        Route::get('/', [TransaksiController::class, 'index']);
        Route::post('/', [TransaksiController::class, 'store']);
        Route::post('/bulk', [TransaksiController::class, 'storeBulk']);
        Route::get('/{id}', [TransaksiController::class, 'show']);
        Route::put('/{id}/status', [TransaksiController::class, 'updateStatus']);
        Route::post('/{id}/payment', [TransaksiController::class, 'uploadPayment']);
        Route::post('/{id}/review', [TransaksiController::class, 'submitReview']);
        Route::delete('/{id}/cancel', [TransaksiController::class, 'cancel']);
    });

    // Payment routes
    Route::prefix('payments')->group(function () {
        Route::get('/', [PaymentController::class, 'index']);
        Route::get('/{id}', [PaymentController::class, 'show']);
        Route::post('/{id}/upload', [PaymentController::class, 'uploadBukti']);
        Route::delete('/{id}/cancel', [PaymentController::class, 'cancel']);
    });

    // Penjual routes
    Route::middleware('role:Penjual')->prefix('seller')->group(function () {
        Route::get('/barangs', [BarangController::class, 'myBarangs']);
        Route::post('/barangs', [BarangController::class, 'store']);
        Route::put('/barangs/{id}', [BarangController::class, 'update']);
        Route::post('/barangs/{id}', [BarangController::class, 'update']); // For FormData with files
        Route::delete('/barangs/{id}', [BarangController::class, 'destroy']);
    });

    // Admin routes
    Route::middleware('role:Admin')->prefix('admin')->group(function () {
        // Barang validation
        Route::get('/barangs', [BarangController::class, 'adminIndex']);
        Route::put('/barangs/{id}/validate', [BarangController::class, 'adminValidate']);
        Route::post('/barangs/{id}/validate', [BarangController::class, 'adminValidate']);
        
        // Future: User management, etc
    });
});
