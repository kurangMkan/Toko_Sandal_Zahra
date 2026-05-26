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
        Schema::create('product_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('size');
            $table->integer('stock')->default(0);
            $table->timestamps();
        });

        // Migrate existing product stock to product_sizes
        $products = \Illuminate\Support\Facades\DB::table('products')->get();
        foreach ($products as $product) {
            $sizes = $product->size ? array_map('trim', explode(',', $product->size)) : ['-'];
            foreach ($sizes as $size) {
                \Illuminate\Support\Facades\DB::table('product_sizes')->insert([
                    'product_id' => $product->id,
                    'size' => $size,
                    'stock' => $product->stock,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_sizes');
    }
};
