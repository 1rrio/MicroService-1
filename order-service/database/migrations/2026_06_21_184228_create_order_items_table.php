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
        Schema::create('order_items', function (Blueprint $table) {     
            $table->id();     
            $table->foreignId('order_id')->constrained()->onDelete('cascade');     
            
            // UBAH BARIS INI: Cukup simpan ID-nya saja tanpa foreign key constraint fisik ke tabel products
            $table->unsignedBigInteger('product_id');     
            
            $table->string('product_name');   // SNAPSHOT: nama produk saat order     
            $table->decimal('price',12,2);    // SNAPSHOT: harga produk saat order     
            $table->integer('quantity');     
            $table->decimal('subtotal',12,2); // price x quantity     
            $table->timestamps(); 
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};