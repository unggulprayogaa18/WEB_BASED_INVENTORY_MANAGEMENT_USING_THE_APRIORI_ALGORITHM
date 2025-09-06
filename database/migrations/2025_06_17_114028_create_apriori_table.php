

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('apriori', function (Blueprint $table) {
            $table->id();
            $table->json('itemset'); // To store itemsets as JSON (e.g., ["Kopi", "Gula"])
            $table->decimal('support', 8, 5); // Support value (e.g., 0.12345)
            $table->string('periode'); // e.g., "Mei 2025" or "2025-05-01_2025-05-31"
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apriori');
    }
};