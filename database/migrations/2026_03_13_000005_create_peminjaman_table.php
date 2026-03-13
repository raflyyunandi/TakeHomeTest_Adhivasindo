<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePeminjamanTable extends Migration
{
    public function up()
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->increments('id_peminjaman');
            $table->unsignedInteger('id_pembaca');
            $table->string('isbn', 20);
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable();
            $table->timestamps();

            $table->foreign('id_pembaca')->references('id_pembaca')->on('pembaca')->cascadeOnDelete();
            $table->foreign('isbn')->references('isbn')->on('buku')->cascadeOnDelete();
            $table->index(['tanggal_pinjam', 'tanggal_kembali']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('peminjaman');
    }
}
