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
            $table->string('slug')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();

            // Product details at purchase time (not live product table, because price/discount may change later)
            $table->string('product_name')->nullable();
            $table->decimal('price', 10, 2)->nullable();   
            $table->decimal('discount', 10, 2)->default(0); 
            $table->integer('quantity')->default(1);
            $table->decimal('total', 12, 2)->nullable(); 
            $table->timestamp('deleted_at')->nullable();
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
