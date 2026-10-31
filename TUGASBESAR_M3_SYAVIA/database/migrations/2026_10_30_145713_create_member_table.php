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
        Schema::create('member', function (Blueprint $table) {
            $table->id();
            $table->string('kode_member', 20);
            $table->string('nama_lengkap', 100);
            $table->string('email', 100);
            $table->string('no_telepon', 20);
            $table->integer('id_level')->default(1);
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->text('alamat')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member');
    }
};
