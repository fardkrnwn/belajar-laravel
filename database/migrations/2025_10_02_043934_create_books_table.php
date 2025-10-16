<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom baru ke tabel books.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('judul')->after('id');
            $table->string('penulis')->after('judul');
            $table->integer('tahun_terbit')->after('penulis');
        });
    }

    /**
     * Hapus kolom jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['judul', 'penulis', 'tahun_terbit']);
        });
    }
};
