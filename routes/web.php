<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\EksporController;
use App\Http\Controllers\ExportController;


// ========================
// 🏠 Halaman Awal
// ========================
Route::get('/', function () {
    return view('welcome');
});

// ========================
// 🔐 Autentikasi (Login & Register)
// ========================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// ========================
// 🚪 Logout
// ========================
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ========================
// 📊 Area yang butuh login
// ========================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Kategori
    Route::resource('/kategori', KategoriController::class);

    // CRUD Buku
    Route::resource('/buku', BukuController::class);

    // CRUD User
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');

    //eksport
    Route::post('/export-buku', [ExportController::class, 'export'])->name('export.buku');
    Route::post('/buku/export/pdf', [BukuController::class, 'exportPdf'])->name('buku.export.Pdf');
    Route::get('/buku/export/docs', [BukuController::class, 'exportDocs'])->name('buku.export.docs');
});
