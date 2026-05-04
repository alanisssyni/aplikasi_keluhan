<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keluhans', function (Blueprint $table) {
            $table->id('id_keluhan');

            //  RELASI PESERTA
           $table->foreignId('id_peserta')->constrained('pesertas') ->cascadeOnDelete();
            //  RELASI ADMIN
            $table->foreignId('id_admin')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnDelete();

            //  TANGGAL KELUHAN
            $table->date('tanggal_keluhan');

            //  DATA KELUHAN
            $table->string('jenis_keluhan', 100);
            $table->text('deskripsi_keluhan');

            //  STATUS
            $table->tinyInteger('status_keluhan')
                ->default(0)
                ->comment('0=Menunggu, 1=Diproses, 2=Selesai');

            $table->timestamps();

            //  INDEX (UNTUK PERFORMANCE SEARCH)
            $table->index(['status_keluhan', 'tanggal_keluhan']);
            $table->index('id_peserta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keluhans');
    }
};