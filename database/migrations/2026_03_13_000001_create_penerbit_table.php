<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePenerbitTable extends Migration
{
    public function up()
    {
        Schema::create('penerbit', function (Blueprint $table) {
            $table->increments('id_penerbit');
            $table->string('nama', 100);
            $table->unsignedInteger('tahun_terbit')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('penerbit');
    }
}
