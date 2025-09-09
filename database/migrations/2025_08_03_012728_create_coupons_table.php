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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique()->index();
            $table->string('coupon_name')->nullable()->index();
            $table->string('coupon_code')->nullable()->index();
            $table->tinyInteger('coupon_type')->default(0)->index()->comment('0 for discount 1 for free piece');
            $table->decimal('min_order_amount', 10, 2)->nullable();
            $table->decimal('capping', 10, 2)->nullable();
            $table->string('product_id')->nullable()->index();
            $table->tinyInteger('status')->default(0)->comment('0=Inactive, 1=Active')->index();
            $table->tinyInteger('created_by')->nullable()->index();
            $table->tinyInteger('updated_by')->nullable()->index();
            $table->tinyInteger('deleted_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
