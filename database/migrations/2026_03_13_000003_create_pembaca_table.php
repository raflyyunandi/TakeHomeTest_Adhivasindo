<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePembacaTable extends Migration
{
    public function up()
    {
        Schema::create('pembaca', function (Blueprint $table) {
            $table->increments('id_pembaca');
            $table->string('nama_depan', 50);
            $table->string('nama_belakang', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->timestamps();

            $table->index(['nama_depan', 'nama_belakang']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembaca');
    }
}
