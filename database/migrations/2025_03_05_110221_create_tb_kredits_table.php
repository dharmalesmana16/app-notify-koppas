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
        Schema::create('tb_kredit', function (Blueprint $table) {
            $table->increments("id");
            $table->unsignedInteger("nasabah_id");
            $table->double("realisasi")->default(0);
            $table->double("jml_pinjaman")->default(0);
            $table->date("jatuh_tempo")->nullable();
            $table->foreign('nasabah_id')->references('id')->on('tb_nasabah')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_kredit');
    }
};
