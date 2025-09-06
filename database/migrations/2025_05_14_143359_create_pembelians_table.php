<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pembelians', function (Blueprint $table) {
            $table->id('id_pembelian'); // Primary key
            $table->date('tanggal_pembelian');
            $table->unsignedBigInteger('id_komponen');
            $table->integer('jumlah_dibeli');
            $table->decimal('harga_per_unit', 10, 2);
            $table->string('foto')->nullable(); // Tambah kolom foto
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('id_komponen')->references('id')->on('komponen')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembelians'); // Harus menghapus seluruh tabel
    }
};
