<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRiwayatMoodsTabelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('riwayat_moods_tabel', function (Blueprint $table) {
        $table->id('id_riwayat');
        $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
        $table->foreignId('id_jurnal')->constrained('jurnal_moods_table')->onDelete('cascade');
        $table->date('tanggal_riwayat');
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
        Schema::dropIfExists('riwayat_moods_tabel');
    }
}
