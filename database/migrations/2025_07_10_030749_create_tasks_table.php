<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Jalankan migrasi untuk membuat tabel.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            // Kunci utama (Primary Key) yang akan bertambah secara otomatis
            $table->id();

            // Nama tugas, berupa string (teks)
            $table->string('name');

            // Prioritas tugas, dengan pilihan 'rendah', 'sedang', 'tinggi'.
            // Nilai default-nya adalah 'sedang'.
            $table->enum('priority', ['rendah', 'sedang', 'tinggi'])->default('sedang');

            // Tanggal jatuh tempo, bisa dikosongkan (nullable).
            $table->date('due_date')->nullable();

            // Status tugas, boolean (true/false).
            // Nilai default-nya adalah false (belum selesai).
            $table->boolean('is_completed')->default(false);

            // Kolom created_at dan updated_at yang akan diisi otomatis oleh Laravel.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * Batalkan migrasi untuk menghapus tabel.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
