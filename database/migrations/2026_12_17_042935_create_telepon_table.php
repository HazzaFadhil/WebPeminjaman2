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
        Schema::create('telepon', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nomor_telepon', 20);
            $table->unsignedInteger('pengguna_id');
            $table->timestamps();

            $table->foreign('pengguna_id')
            ->references('id')
            ->on('pengguna')
            ->onDelete('cascade');  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telepon');
    }
};
