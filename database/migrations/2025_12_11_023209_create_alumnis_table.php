<?php

// database/migrations/..._create_alumni_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->string('nim')->unique(); // Nomor Induk Mahasiswa
            $table->string('nama');
            $table->string('jurusan');
            $table->year('tahun_lulus');
            $table->string('pekerjaan')->nullable();
            $table->string('email')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
