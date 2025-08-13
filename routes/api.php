<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuratRequestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminUserController; // <<< TAMBAHKAN BARIS INI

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

// --- Rute Autentikasi (Public - tidak memerlukan token) ---
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// --- Rute yang Dilindungi (Memerlukan Token Sanctum - untuk user biasa & admin) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']); // Mengambil detail user yang login
    Route::put('user/biodata', [AuthController::class, 'updateBiodata']); // Update biodata user

    // Rute Permohonan Surat untuk Pengguna Biasa
    Route::post('surat-request/create', [SuratRequestController::class, 'create']);
    Route::get('surat-requests/me', [SuratRequestController::class, 'getUserSuratRequests']);
    Route::get('user/surat-requests', [SuratRequestController::class, 'getUserSuratRequests']); // Endpoint baru untuk mengambil surat user sendiri
    Route::get('surat-request/{id}', [SuratRequestController::class, 'show']); // User bisa lihat detail suratnya sendiri

    // Endpoint untuk mendapatkan signed URL download surat (masih memerlukan token autentikasi awal)
    Route::get('surat-request/{id}/generate-download-url', [SuratRequestController::class, 'getSignedDownloadUrl']);
});

// --- Rute Khusus Admin (Memerlukan Token Sanctum DAN Role 'admin') ---
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // Data Surat Keterangan (Admin bisa melihat semua permohonan)
    Route::get('surat-requests', [SuratRequestController::class, 'index']); // Mengambil semua surat request
    Route::post('surat-requests/{id}/update-status', [SuratRequestController::class, 'updateStatus']); // Update status & nomor surat

    // Data Warga (Admin bisa melihat & mengelola user) <<< BARU DITAMBAHKAN
    Route::get('users', [AdminUserController::class, 'index']);
    Route::get('users/{id}', [AdminUserController::class, 'show']);
    Route::put('users/{id}', [AdminUserController::class, 'update']);
    Route::delete('users/{id}', [AdminUserController::class, 'destroy']);
});


// --- Route untuk Download Surat (Dilindungi oleh Signed URL - Publicly Accessible with Valid Signature) ---
// Route ini HARUS di luar group 'auth:sanctum' karena akan dipanggil langsung oleh browser/viewer PDF
Route::get('surat-request/{id}/download', [SuratRequestController::class, 'downloadSurat'])
    ->name('download.surat')
    ->middleware('signed');