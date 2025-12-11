<?php

// database/migrations/..._add_files_to_alumni_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            // Kolom untuk path foto profil (gambar)
            $table->string('foto')->nullable()->after('email');
            // Kolom untuk path sertifikat (pdf/gambar), bersifat opsional
            $table->string('sertifikat')->nullable()->after('foto');
        });
    }

    public function down(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            $table->dropColumn('foto');
            $table->dropColumn('sertifikat');
        });
    }
};
