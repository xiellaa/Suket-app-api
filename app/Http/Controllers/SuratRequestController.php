<?php

namespace App\Http\Controllers;

use App\Models\SuratRequest;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL; 

class SuratRequestController extends Controller
{
    // ---------------------------------------------
    // Fungsi untuk membuat request surat baru
    public function create(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'jenis_surat' => 'required|string|max:255',
            'keperluan' => 'required|string',
            'jenis_usaha' => 'nullable|string|max:255', 
            'scan_ktp' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,pdf|max:5048', 
            'scan_kk' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,pdf|max:5048', 
        ]);

        $scanKtpPath = null;
        if ($request->hasFile('scan_ktp')) {
            $scanKtpPath = $request->file('scan_ktp')->store('scans/ktp', 'public');
        }

        $scanKkPath = null;
        if ($request->hasFile('scan_kk')) {
            $scanKkPath = $request->file('scan_kk')->store('scans/kk', 'public');
        }

        $nomor_urut = SuratRequest::whereYear('created_at', Carbon::now()->year)
                                 ->whereMonth('created_at', Carbon::now()->month)
                                 ->count() + 1;
        $nomor_surat = sprintf(
            "%s/%s/%s/%s",
            $request->jenis_surat,
            Carbon::now()->year,
            Carbon::now()->format('m'),
            str_pad($nomor_urut, 3, '0', STR_PAD_LEFT)
        );

        // PERBAIKAN DI SINI: Ubah string kosong menjadi null untuk jenis_usaha
        $jenisUsahaToSave = empty($request->jenis_usaha) ? null : $request->jenis_usaha;

        $suratRequest = SuratRequest::create([
            'user_id' => $user->id, 
            'jenis_surat' => $request->jenis_surat,
            'nomor_surat' => $nomor_surat, 
            'keperluan' => $request->keperluan,
            'jenis_usaha' => $jenisUsahaToSave, // Gunakan nilai yang sudah diproses
            'scan_ktp_path' => $scanKtpPath,
            'scan_kk_path' => $scanKkPath,
            'status' => 'Diajukan', 
            'catatan_admin' => null,
        ]);

        return response()->json([
            'message' => 'Surat request created successfully.',
            'surat_request' => $suratRequest
        ], 201);
    }

    // ---------------------------------------------
    // Fungsi untuk mendapatkan semua request surat (untuk admin)
    public function index()
    {
        $suratRequests = SuratRequest::with('user')->get();
        return response()->json($suratRequests);
    }

    // ---------------------------------------------
    // Fungsi untuk mendapatkan request surat berdasarkan ID (digunakan oleh user dan admin)
    public function show($id)
    {
        $suratRequest = SuratRequest::with('user')->find($id);

        if (!$suratRequest) {
            return response()->json(['message' => 'Surat request not found.'], 404);
        }

        // Otorisasi: User hanya bisa melihat suratnya sendiri, Admin bisa melihat semua
        if (Auth::user()->role === 'user' && $suratRequest->user_id !== Auth::id()) {
            return response()->json(['message' => 'Anda tidak memiliki izin untuk melihat surat ini.'], 403);
        }

        return response()->json($suratRequest);
    }

    // ---------------------------------------------
    // Fungsi untuk mendapatkan request surat user yang sedang login
    public function getUserSuratRequests(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized. No authenticated user.'], 401);
        }
        $suratRequests = $user->suratRequests()->get();
        return response()->json($suratRequests);
    }

    // ---------------------------------------------
    // Fungsi untuk update status request surat (untuk admin)
    public function updateStatus(Request $request, $id)
    {
        $suratRequest = SuratRequest::find($id);

        if (!$suratRequest) {
            return response()->json(['message' => 'Surat request not found.'], 404);
        }

        $request->validate([
            'status' => 'required|in:Diajukan,Disetujui,Ditolak,Diproses', 
            'nomor_surat' => 'nullable|string|max:255',
            'catatan_admin' => 'nullable|string',
        ]);

        if ($request->status === 'Disetujui' && $request->has('nomor_surat') && $request->nomor_surat != null) {
            $suratRequest->nomor_surat = $request->nomor_surat;
        } elseif ($request->status !== 'Disetujui') {
            $suratRequest->nomor_surat = null;
        }

        $suratRequest->status = $request->status;
        $suratRequest->catatan_admin = $request->catatan_admin;
        $suratRequest->save();

        return response()->json([
            'message' => 'Surat request status updated successfully.',
            'surat_request' => $suratRequest
        ]);
    }

    // ---------------------------------------------
    // FUNGSI: Menghasilkan Signed URL untuk download (Diperbaiki untuk Admin)
    public function getSignedDownloadUrl(Request $request, $id)
    {
        $user = Auth::user();
        
        $surat = SuratRequest::find($id);

        if (!$surat) {
            return response()->json(['message' => 'Surat request not found.'], 404);
        }

        // Admin bisa melihat semua surat, user hanya surat miliknya
        if ($user->role === 'admin') {
            // Admin memiliki akses ke surat apa pun
        } elseif ($user->role === 'user') {
            // User biasa hanya bisa mengunduh surat miliknya sendiri
            if ($surat->user_id !== $user->id) {
                return response()->json(['message' => 'Anda tidak memiliki izin untuk mengunduh surat ini.'], 403);
            }
        } else {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        // Buat URL yang ditandatangani, berlaku selama 5 menit
        $signedUrl = URL::temporarySignedRoute(
            'download.surat', 
            now()->addMinutes(5), 
            ['id' => $surat->id] 
        );

        return response()->json(['download_url' => $signedUrl]);
    }

    // ---------------------------------------------
    // Fungsi untuk download/VIEW surat
    public function downloadSurat(Request $request, $id)
    {
        if (! $request->hasValidSignature()) {
            // Middleware 'signed' di route akan menangani ini.
        }
        
        $surat = SuratRequest::find($id);

        if (!$surat || $surat->status !== 'Disetujui' || !$surat->nomor_surat) {
            abort(404, 'Surat not found or not approved for download.');
        }

        $viewName = '';
        switch ($surat->jenis_surat) {
            case 'SKTM':
                $viewName = 'surat.sktm';
                break;
            case 'SKU':
                $viewName = 'surat.sku';
                break;
            case 'SKD':
                $viewName = 'surat.skd';
                break;
            default:
                abort(400, 'Jenis surat tidak dikenal.');
        }

        $userData = User::find($surat->user_id);
        if (!$userData) {
            abort(404, 'User data for surat not found.');
        }

        $pdf = PDF::loadView($viewName, compact('surat', 'userData'));

        $nomorSuratClean = str_replace(['/', '\\'], '-', $surat->nomor_surat);
        $fileName = 'surat-' . $surat->jenis_surat . '-' . $nomorSuratClean . '.pdf';

        return $pdf->stream($fileName); // Menggunakan stream() untuk view di browser
    }
}