<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom-kolom biodata
            $table->string('nik')->unique()->after('email')->nullable(); // NIK unik
            $table->string('jenis_kelamin')->after('nik')->nullable(); // Laki-laki/Perempuan
            $table->string('tempat_lahir')->after('jenis_kelamin')->nullable();
            $table->date('tanggal_lahir')->after('tempat_lahir')->nullable();
            $table->string('agama')->after('tanggal_lahir')->nullable();
            $table->text('alamat')->after('agama')->nullable();
            $table->string('telepon')->after('alamat')->nullable();
            $table->string('status_warga')->after('telepon')->nullable(); // Misal: Mahasiswa, Pelajar, dll.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom-kolom biodata jika di-rollback
            $table->dropColumn([
                'nik',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'agama',
                'alamat',
                'telepon',
                'status_warga',
            ]);
        });
    }
};