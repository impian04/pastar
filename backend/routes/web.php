<?php

use App\Http\Controllers\HomepageController;
use App\Http\Controllers\AdminMengelolaAkunController;
use App\Http\Controllers\AdminValidasiBarangController;
use App\Http\Controllers\PembeliMelakukanTransaksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatusTransaksi;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenjualBarangController;
use App\Http\Controllers\PembeliCatalogController;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// })->name('/');
// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomepageController::class, 'index'])->name('index');

// Autentikasi
Route::get('/register', [AuthController::class, 'registerget'])->name('auth.register');
Route::post('/register', [AuthController::class, 'registerpost'])->name('auth.register.post');
Route::get('/login', [AuthController::class, 'loginget'])->name('auth.login');
Route::post('/login', [AuthController::class, 'loginpost'])->name('auth.login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Mengelola Profile
Route::middleware('auth')->group(function () {
    // Route::resource('profile', ProfileController::class, [
    //     'names' => [
    //         'index' => 'profile.index',
    //         'create' => 'profile.create',
    //         'store' => 'profile.store',
    //         'show' => 'profile.show',
    //         'edit' => 'profile.edit',
    //         'update' => 'profile.update',
    //         'destroy' => 'profile.destroy',
    //         ]
    //     ]);

    Route::resource('profile', ProfileController::class, [
        'names' => [
            'index' => 'profile.index',
            'create' => 'profile.create',
            'store' => 'profile.store',
            'show' => 'profile.show',
            'edit' => 'profile.edit',
            'update' => 'profile.update',
            'destroy' => 'profile.destroy',
        ]
    ]);

    Route::get('statustransaksi', [StatusTransaksi::class, 'index'])->name('statustransaksi.index');
    Route::get('statustransaksi/filter', [StatusTransaksi::class, 'indexdenganfilter'])->name('statustransaksidenganfilter.index');
    Route::put('statustransaksi/{id}', [StatusTransaksi::class, 'update'])->name('statustransaksi.update');
    Route::get('statustransaksi/editpembayaranget/{editpembayaranget}', [StatusTransaksi::class, 'editpembayaranget'])->name('statustransaksi.editpembayaranget');
    Route::put('statustransaksi/updatepembayaranpost/{id}', [StatusTransaksi::class, 'updatepembayaranpost'])->name('statustransaksi.updatepembayaranpost');
    Route::get('statustransaksi/editpenilaianget/{editpenilaianget}', [StatusTransaksi::class, 'editpenilaianget'])->name('statustransaksi.editpenilaianget');
    Route::put('statustransaksi/updatepenilaianpost/{id}', [StatusTransaksi::class, 'updatepenilaianpost'])->name('statustransaksi.updatepenilaianpost');
});
Route::middleware('auth')->group(function () {
});

// Admin
Route::middleware('auth')->prefix('statustransaksi')->group(function () {
    Route::get('admin', function () {
        return view('admin.index');
    })->name('admin.index');
});

Route::middleware(['auth', 'role:Admin'])->prefix('adminz')->group(function () {
    Route::resource('mengelolaakun', AdminMengelolaAkunController::class, [
        'names' => [
            'index' => 'admin.mengelolaakun.index',
            'create' => 'admin.mengelolaakun.create',
            'store' => 'admin.mengelolaakun.store',
            'show' => 'admin.mengelolaakun.show',
            'edit' => 'admin.mengelolaakun.edit',
            'update' => 'admin.mengelolaakun.update',
            'destroy' => 'admin.mengelolaakun.destroy',
        ]
    ]);
    Route::get('validasibarang', [AdminValidasiBarangController::class, 'index'])->name('admin.validasibarang.index');
    Route::get('validasibarang/filter', [AdminValidasiBarangController::class, 'indexdenganfilter'])->name('admin.validasibarangdenganfilter.index');
    Route::put('validasibarangaccept/{id}', [AdminValidasiBarangController::class, 'updateaccept'])->name('admin.validasibarang.updateaccept');
    Route::put('validasibarangdecline/{id}', [AdminValidasiBarangController::class, 'updatedecline'])->name('admin.validasibarang.updatedecline');
});

// Penjual
Route::middleware(['auth', 'role:Penjual'])->group(function () {
    Route::get('penjual', function () {
        return view('penjual.index');
    })->name('penjual.index');
});

Route::middleware(['auth', 'role:Penjual'])->prefix('penjual')->group(function () {
    Route::resource('mengelolabarang', PenjualBarangController::class, [
        'names' => [
            'index' => 'penjual.mengelolabarang.index',
            'create' => 'penjual.mengelolabarang.create',
            'store' => 'penjual.mengelolabarang.store',
            'show' => 'penjual.mengelolabarang.show',
            'edit' => 'penjual.mengelolabarang.edit',
            'update' => 'penjual.mengelolabarang.update',
            'destroy' => 'penjual.mengelolabarang.destroy',
        ]
    ]);
    Route::get('penjual/mengelolabarang/filter', [PenjualBarangController::class, 'indexdenganfilter'])->name('penjual.mengelolabarangdenganfilter.index');

    Route::resource('validasitransaksi', PenjualBarangController::class, [
        'names' => [
            'index' => 'penjual.validasitransaksi.index',
            'create' => 'penjual.validasitransaksi.create',
            'store' => 'penjual.validasitransaksi.store',
            'show' => 'penjual.validasitransaksi.show',
            'edit' => 'penjual.validasitransaksi.edit',
            'update' => 'penjual.validasitransaksi.update',
            'destroy' => 'penjual.validasitransaksi.destroy',
        ]
    ]);

    Route::put('/updatesellerstatus', [ProfileController::class, 'updatesellerstatus'])->name('penjual.mengelolaprofile.updatesellerstatus');
});

// Pembeli
Route::middleware(['auth', 'role:Pembeli'])->group(function () {
    Route::get('pembeli', function () {
        return view('pembeli.index');
    })->name('pembeli.index');
});

Route::middleware(['auth', 'role:Pembeli'])->prefix('pembeli')->group(function () {

    Route::get('melakukantransaksi/create/{id}', [PembeliMelakukanTransaksiController::class, 'create'])->name('pembeli.melakukantransaksi.create');
    Route::resource('melakukantransaksi', PembeliMelakukanTransaksiController::class, [
        'names' => [
            'index' => 'pembeli.melakukantransaksi.index',
            // 'create' => 'pembeli.melakukantransaksi.create',
            'store' => 'pembeli.melakukantransaksi.store',
            'show' => 'pembeli.melakukantransaksi.show',
            'edit' => 'pembeli.melakukantransaksi.edit',
            'update' => 'pembeli.melakukantransaksi.update',
            'destroy' => 'pembeli.melakukantransaksi.destroy',
        ]
    ]);
    route::post('pembeli/melakukantransaksi/create/{id}');
    // Route::get('statustransaksipembeli', [StatusTransaksi::class, 'indexpembeli'])->name('pembeli.statustransaksipembeli.index');
    // Route::get('statustransaksipembeli/filter', [StatusTransaksi::class, 'indexpembelidenganfilter'])->name('pembeli.statustransaksipembelidenganfilter.index');
});

Route::middleware(['auth', 'role:Pembeli'])->group(function () {

    // Route::get('melakukantransaksi/create/{id}', [PembeliMelakukanTransaksiController::class, 'create'])->name('pembeli.melakukantransaksi.create');
    Route::resource('catalog', PembeliCatalogController::class, [
        'names' => [
            'index' => 'pembeli.catalog.index',
            // 'create' => 'pembeli.catalog.create',
            'store' => 'pembeli.catalog.store',
            'show' => 'pembeli.catalog.show',
            // 'edit' => 'pembeli.catalog.edit',
            // 'update' => 'pembeli.catalog.update',
            // 'destroy' => 'pembeli.catalog.destroy',
        ]
    ]);
    // route::post('pembeli/melakukantransaksi/create/{id}');
    // Route::get('statustransaksipembeli', [StatusTransaksi::class, 'indexpembeli'])->name('pembeli.statustransaksipembeli.index');
    // Route::get('statustransaksipembeli/filter', [StatusTransaksi::class, 'indexpembelidenganfilter'])->name('pembeli.statustransaksipembelidenganfilter.index');
});

Route::get('/get-penjual-phone-number/{userId}', function ($userId) {
    $penjual = User::findOrFail($userId);
    return response()->json(['phone_number' => $penjual->UserNomorTelepon]);
});

Route::get('/carabelanja', [\App\Http\Controllers\CaraBelanjaController::class, 'show'])->name('carabelanja.show');
// Route::get('logout', [AuthController::class, 'logout'])->name('auth.logout');
