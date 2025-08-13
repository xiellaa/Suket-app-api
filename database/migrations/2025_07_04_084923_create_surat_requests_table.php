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
        Schema::create('surat_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Menghubungkan ke user yang mengajukan
            $table->string('jenis_surat'); // Misal: SKU, SKTM, SKD
            $table->string('keperluan')->nullable(); // Keperluan spesifik permohonan
            $table->string('nomor_surat')->nullable(); // Nomor surat yang akan diterbitkan admin
            $table->string('scan_ktp_path')->nullable(); // Path file scan KTP
            $table->string('scan_kk_path')->nullable(); // Path file scan KK
            $table->enum('status', ['Diajukan', 'Diproses', 'Disetujui', 'Ditolak'])->default('Diajukan'); // Status permohonan
            $table->text('catatan_admin')->nullable(); // Catatan dari admin jika diperlukan
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_requests');
    }
};