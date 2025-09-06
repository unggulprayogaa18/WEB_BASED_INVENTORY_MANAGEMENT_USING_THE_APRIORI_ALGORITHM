<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id('idtransaksi');
            $table->date('tanggaltransaksi');

            // Foreign key ke tabel komponen
            $table->foreignId('id_komponen')->constrained('komponen')->onDelete('cascade');

            $table->integer('jumlahterjual');
            $table->bigInteger('totalharga');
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
        Schema::dropIfExists('penjualans');
    }
};
