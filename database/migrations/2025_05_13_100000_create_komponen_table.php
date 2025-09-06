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
       Schema::create('komponen', function (Blueprint $table) {
        $table->id(); // Primary key, default nama kolom 'id'
        $table->string('nama_komponen', 100); // Nama komponen
        $table->string('kategori', 50); // Kategori komponen
        $table->decimal('harga', 10, 2); // Harga komponen
        $table->integer('stok_terkini'); // Jumlah stok terkini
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
        Schema::dropIfExists('komponen');
    }
};