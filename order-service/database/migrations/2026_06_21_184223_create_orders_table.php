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
        Schema::create('orders', function (Blueprint $table) {     
            $table->id();     
            $table->foreignId('user_id')->constrained('users'); // buyer     
            $table->string('order_number')->unique();  // ORD-20241201-0001     
        $table->enum('status',['pending','processing','shipped','delivered','cancelled'])  ->default('pending');     
        $table->decimal('total_amount',12,2)->default(0);     
        $table->text('shipping_address');     
        $table->text('notes')->nullable();     
        $table->timestamps(); }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
