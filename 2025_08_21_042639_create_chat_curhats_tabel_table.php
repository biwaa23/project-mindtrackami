<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChatCurhatsTabelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chat_curhats_tabel', function (Blueprint $table) {
        $table->id('id_chat');
        $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
        $table->text('pesan');
        $table->timestamp('tanggal_kirim')->useCurrent();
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
        Schema::dropIfExists('chat_curhats_tabel');
    }
}
