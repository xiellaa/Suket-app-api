<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminUserController extends Controller
{
    /**
     * Display a listing of all users.
     * (For Admin only)
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // Mengambil semua user, kecuali admin yang sedang login itu sendiri (opsional, tergantung kebutuhan)
        // Atau ambil semua dan biarkan frontend yang memfilter jika perlu
        $users = User::all(); // Mengambil semua user
        // Jika ingin mengecualikan admin yang sedang login:
        // $users = User::where('id', '!=', auth()->user()->id)->get();

        return response()->json($users, 200);
    }

    /**
     * Display the specified user.
     * (For Admin only)
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        return response()->json($user, 200);
    }

    /**
     * Update the specified user in storage.
     * (For Admin only - Admin can update any user)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json(['message' => 'User not found.'], 404);
            }

            // Validasi input
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                // Email unik, kecuali untuk user yang sedang diupdate
                'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
                'password' => ['nullable', 'string', 'min:8', 'confirmed'], // Password opsional, bisa diganti
                'role' => ['required', 'string', Rule::in(['user', 'admin'])], // Admin bisa mengubah role
                'nik' => ['nullable', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
                'jenis_kelamin' => ['nullable', 'string', Rule::in(['Laki-laki', 'Perempuan'])],
                'tempat_lahir' => ['nullable', 'string', 'max:255'],
                'tanggal_lahir' => ['nullable', 'date'],
                'agama' => ['nullable', 'string', 'max:255'],
                'alamat' => ['nullable', 'string'],
                'telepon' => ['nullable', 'string', 'max:255'],
                'status_warga' => ['nullable', 'string', 'max:255'],
            ]);

            // Update data user
            $user->name = $request->name;
            $user->email = $request->email;
            if ($request->filled('password')) { // Hanya update password jika field diisi
                $user->password = Hash::make($request->password);
            }
            $user->role = $request->role; // Update role

            // Update biodata
            $user->nik = $request->nik;
            $user->jenis_kelamin = $request->jenis_kelamin;
            $user->tempat_lahir = $request->tempat_lahir;
            $user->tanggal_lahir = $request->tanggal_lahir;
            $user->agama = $request->agama;
            $user->alamat = $request->alamat;
            $user->telepon = $request->telepon;
            $user->status_warga = $request->status_warga;

            $user->save();

            return response()->json([
                'message' => 'User updated successfully!',
                'user' => $user,
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred during user update.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified user from storage.
     * (For Admin only)
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }
        
        // Opsional: Mencegah admin menghapus dirinya sendiri
        if ($user->id === auth()->user()->id) {
            return response()->json(['message' => 'Anda tidak bisa menghapus akun Anda sendiri.'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully!'], 200);
    }
}