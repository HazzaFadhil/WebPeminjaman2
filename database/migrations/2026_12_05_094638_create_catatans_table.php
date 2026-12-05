<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Samakan nama tabel dengan $table di Model ('catatan')
        Schema::create('catatan', function (Blueprint $table) {
            $table->id();
            // 2. Tambahkan kolom judul dan isi
            $table->string('judul');
            $table->text('isi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // 3. Samakan juga nama tabel di method down()
        Schema::dropIfExists('catatan');
    }
};
