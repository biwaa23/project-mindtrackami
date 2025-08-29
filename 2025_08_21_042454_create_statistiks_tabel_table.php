<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatistiksTabelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('statistiks_tabel', function (Blueprint $table) {
        $table->id('id_statistik');
        $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
        $table->string('periode');
        $table->integer('rata_mood');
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
        Schema::dropIfExists('statistiks_tabel');
    }
}
