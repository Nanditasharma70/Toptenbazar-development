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
            $table->string('slug')->nullable()->index();
            $table->string('order_id')->nullable()->index();
            $table->string('customer_id')->nullable()->index();
            $table->unsignedBigInteger('total_items')->nullable();
            $table->enum('status', [
                        'pending', 'confirmed', 'paid', 'shipped', 'delivered', 'cancelled'
                    ])->default('pending');
            $table->string('address_id')->nullable();
            #Payments
            $table->enum('payment_method', ['cod', 'card', 'upi', 'wallet'])->default('cod');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->decimal('total_amount', 12, 2)->nullable();
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('final_amount', 12, 2)->nullable()->comment('total - discount + shipping'); 
            $table->unsignedBigInteger('delivery_man_id')->nullable()->comment('assigned delivery man');

            $table->string('cancel_reason')->nullable();
            #timestamps
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
