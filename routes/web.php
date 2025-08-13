<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarkelController;
use App\Http\Controllers\BarmasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DataBrgController;
use App\Http\Controllers\DataSupController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\SatuanController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Group Route Admin
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/profile', [ProfileController::class,'index'])->name('admin.profile');
    Route::put('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('admin.update-password');
    
    // Resource Routes
    Route::resource('/databrg', DataBrgController::class)->names('admin.databrg');
    Route::resource('/satuan', SatuanController::class)->names('admin.satuan');
    Route::resource('/kategori', KategoriController::class)->names('admin.kategori');
    Route::resource('/barmas', BarmasController::class)->names('admin.barmas');
    Route::resource('/barkel', BarkelController::class)->names('admin.barkel');
    Route::resource('/datasup', DataSupController::class)->names('admin.datasup');
    
    // PDF and Custom Routes
    Route::get('/datasup/{id}/cetak-pdf', [DataSupController::class, 'cetakPdf'])->name('admin.datasup.pdf');
    Route::resource('/laporan', LaporanStokController::class)->names('admin.laporan');
    Route::get('/laporan_barmas', [LaporanStokController::class, 'laporan_barmas'])->name('admin.laporan.laporan_barmas');
    Route::get('/laporan_barkel', [LaporanStokController::class, 'laporan_barkel'])->name('admin.laporan.laporan_barkel');
    // Route::get('/laporan/filter-stok', [LaporanStokController::class, 'filterStok']);
    Route::get('/cetak', [LaporanStokController::class, 'cetak'])->name('admin.laporan.cetak');
    Route::get('/barmas_pdf', [LaporanStokController::class, 'barmas_pdf'])->name('admin.laporan.barmas_pdf');
    Route::get('/barkel_pdf', [LaporanStokController::class, 'barkel_pdf'])->name('admin.laporan.barkel_pdf');
});

// Route Auth (tanpa prefix /admin)
Route::get('/register-admin', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register-admin', [AuthController::class, 'register']);
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Group Route Owner
Route::middleware(['auth', 'role:owner'])->prefix('owner')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'ownerDashboard'])->name('owner.dashboard');
    Route::get('/profile', [ProfileController::class,'index'])->name('owner.profile');
    Route::put('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('owner.update-password');

    Route::resource('/laporan', LaporanStokController::class)->names('owner.laporan');
    Route::get('/laporan_barmas', [LaporanStokController::class, 'laporan_barmas'])->name('owner.laporan.laporan_barmas');
    Route::get('/laporan_barkel', [LaporanStokController::class, 'laporan_barkel'])->name('owner.laporan.laporan_barkel');

});
