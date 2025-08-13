<?php // Pastikan ini adalah baris pertama di file, tanpa spasi atau karakter di atasnya

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\SuratRequest; // Pastikan ini diimpor jika Anda menggunakan relasi suratRequests()

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // PERBAIKAN: Tambahkan 'role' di sini
        'nik',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'telepon',
        'status_warga',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'tanggal_lahir' => 'date',
    ];

    // --- TAMBAHKAN FUNGSI RELATIONSHIP INI ---
    /**
     * Get the surat requests for the user.
     */
    public function suratRequests()
    {
        return $this->hasMany(SuratRequest::class);
    }
    // ----------------------------------------
}