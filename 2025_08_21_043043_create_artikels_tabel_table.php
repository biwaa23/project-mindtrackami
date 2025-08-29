<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArtikelsTabelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('artikels_tabel', function (Blueprint $table) {
        $table->id('id_artikel');
        $table->string('judul');
        $table->text('isi');
        $table->string('kategori')->nullable();
        $table->date('tanggal_terbit');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('artikels_tabel');
    }
}
