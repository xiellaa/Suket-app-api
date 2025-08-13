<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule; // Tambahkan ini untuk rule validasi unik

class AuthController extends Controller
{
    /**
     * Register new user with biodata.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        try {
            // --- MODIFIKASI DIMULAI DARI SINI (untuk register) ---
            // Validasi input dari request, termasuk kolom biodata
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                // Kolom biodata (opsional saat register, bisa diisi nanti)
                'nik' => ['nullable', 'string', 'max:255', 'unique:users'],
                'jenis_kelamin' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
                'tempat_lahir' => ['nullable', 'string', 'max:255'],
                'tanggal_lahir' => ['nullable', 'date'],
                'agama' => ['nullable', 'string', 'max:255'],
                'alamat' => ['nullable', 'string'],
                'telepon' => ['nullable', 'string', 'max:255'],
                'status_warga' => ['nullable', 'string', 'max:255'],
            ]);

            // Buat user baru dengan data biodata
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'nik' => $request->nik,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'agama' => $request->agama,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
                'status_warga' => $request->status_warga,
            ]);
            // --- MODIFIKASI BERAKHIR DI SINI ---

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'User registered successfully!',
                'user' => $user,
                'token' => $token,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred during registration.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Authenticate user and generate Sanctum token.
     * (Tidak ada perubahan pada fungsi login ini)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => ['required', 'string', 'email'],
                'password' => ['required', 'string'],
            ]);

            if (!Auth::attempt($request->only('email', 'password'))) {
                return response()->json([
                    'message' => 'Invalid login credentials.',
                ], 401);
            }

            $user = $request->user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Logged in successfully!',
                'user' => $user,
                'token' => $token,
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred during login.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Log out user (revoke current token).
     * (Tidak ada perubahan pada fungsi logout ini)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully!',
        ], 200);
    }

    /**
     * Get authenticated user details.
     * (Tidak ada perubahan pada fungsi user ini)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function user(Request $request)
    {
        // Mengembalikan detail user yang sedang terautentikasi (sekarang termasuk biodata)
        return response()->json([
            'user' => $request->user(),
        ], 200);
    }

    // --- FUNGSI BARU UNTUK UPDATE BIODATA DIMULAI DARI SINI ---
    /**
     * Update authenticated user's biodata.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateBiodata(Request $request)
    {
        try {
            $user = Auth::user(); // Dapatkan user yang sedang terautentikasi

            if (!$user) {
                return response()->json(['message' => 'User not authenticated.'], 401);
            }

            // Validasi input biodata
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                // NIK harus unik, kecuali untuk user yang sedang login
                'nik' => ['nullable', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
                'jenis_kelamin' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
                'tempat_lahir' => ['nullable', 'string', 'max:255'],
                'tanggal_lahir' => ['nullable', 'date'],
                'agama' => ['nullable', 'string', 'max:255'],
                'alamat' => ['nullable', 'string'],
                'telepon' => ['nullable', 'string', 'max:255'],
                'status_warga' => ['nullable', 'string', 'max:255'],
            ]);

            // Perbarui data user
            $user->name = $request->name; // Nama juga bisa diupdate
            $user->nik = $request->nik;
            $user->jenis_kelamin = $request->jenis_kelamin;
            $user->tempat_lahir = $request->tempat_lahir;
            $user->tanggal_lahir = $request->tanggal_lahir;
            $user->agama = $request->agama;
            $user->alamat = $request->alamat;
            $user->telepon = $request->telepon;
            $user->status_warga = $request->status_warga;

            $user->save(); // Simpan perubahan ke database

            return response()->json([
                'message' => 'Biodata updated successfully!',
                'user' => $user,
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred during biodata update.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    // --- FUNGSI BARU UNTUK UPDATE BIODATA BERAKHIR DI SINI ---
}