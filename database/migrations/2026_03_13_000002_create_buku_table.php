<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBukuTable extends Migration
{
    public function up()
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->string('isbn', 20)->primary();
            $table->string('judul', 200);
            $table->string('edisi', 50)->nullable();
            $table->string('kategori', 50)->nullable();
            $table->decimal('harga', 10, 2)->nullable();
            $table->unsignedInteger('id_penerbit')->nullable();
            $table->timestamps();

            $table->foreign('id_penerbit')->references('id_penerbit')->on('penerbit')->nullOnDelete();
            $table->index(['judul', 'kategori']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('buku');
    }
}
