<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('sku')->nullable()->unique();
            $table->integer('stock')->default(0);
            $table->decimal('price', 12, 2)->nullable();
            $table->string('attribute')->nullable(); // single attribute (e.g., size)
            $table->string('value')->nullable();     // single value (e.g., 42)
            $table->json('attributes_json')->nullable(); // multi-attribute (e.g., {"size":"42","color":"Black"})
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};
