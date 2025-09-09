<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->string('code')->nullable()->index();
            $table->longText('description')->nullable();
            $table->string('name')->nullable()->index();
            $table->integer('categ_id')->nullable()->index();
            $table->integer('subcat_id')->nullable()->index();
            $table->bigInteger('price')->nullable()->index();
            $table->unsignedBigInteger('tag_id')->nullable();
            $table->enum('discount_type', ["fixed","percent"]);
            $table->bigInteger('discount_amount')->nullable();
            $table->unsignedBigInteger('variation_id')->nullable()->index();
            $table->unsignedBigInteger('unit_id')->nullable()->index();
            $table->unsignedBigInteger('quantity')->nullable()->index()->default(1);
            $table->tinyInteger('updated_by')->nullable()->index();
            $table->tinyInteger('deleted_by')->nullable()->index();
            $table->timestamp('deleted_at');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
