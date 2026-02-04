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
        Schema::create('tb_pinjam', function(Blueprint $table){
            $table->increments('idpinjam');
            $table->unsignedInteger('idsiswa');
            $table->foreign('idsiswa')
                  ->references('idsiswa')
                  ->on('tb_siswa')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();
            $table->unsignedInteger('idpetugas');
            $table->foreign('idpetugas')
                  ->references('idpetugas')
                  ->on('tb_petugas')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();
            $table->datetime('waktupinjam');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_pinjam');
    }
};
