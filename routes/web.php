<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FirebaseAuthController;
use App\Http\Controllers\Admin\FirestoreController;
use App\Http\Controllers\Admin\AppCheckController;

// 1. Redirect otomatis saat artisan serve dibuka
Route::get('/', function () {
    return redirect()->route('admin.dashboard'); // Menggunakan nama route lebih aman dibanding hardcode URL
});

// 2. Grup Panel Admin
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Users (Firebase Auth)
    Route::get('/users', [FirebaseAuthController::class, 'index'])->name('users.index');
    
    // Firestore CRUD
    Route::get('/firestore', [FirestoreController::class, 'index'])->name('firestore.index');
    Route::get('/firestore/create', [FirestoreController::class, 'create'])->name('firestore.create');
    Route::post('/firestore/store', [FirestoreController::class, 'store'])->name('firestore.store');

    // App Check
    Route::get('/app-check', [AppCheckController::class, 'index'])->name('appcheck.index');

    // CATATAN: Route duplikat /admin/firestore/create sudah dihapus 
    // karena sudah diwakili oleh Route::get('/firestore/create'...) di atas.
});