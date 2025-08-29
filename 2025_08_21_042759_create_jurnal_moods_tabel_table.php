<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJurnalMoodsTabelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jurnal_moods_tabel', function (Blueprint $table) {
        $table->id('id_jurnal');
        $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
        $table->date('tanggal_catat');
        $table->string('mood');
        $table->text('deskripsi')->nullable();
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
        Schema::dropIfExists('jurnal_moods_tabel');
    }
}
