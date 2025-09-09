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
        Schema::create('set_charge_configs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->index();
            $table->unsignedBigInteger('charge_config_id')->index();
            $table->string('name')->nullable();
            $table->unsignedTinyInteger('charge_type')->nullable()->index()->comment('0 for delivery charge and 1 for handling charge');
            $table->unsignedBigInteger('caculation_type')->nullable()->index()->comment('0 for percent and 1 for fixed');
            $table->unsignedBigInteger('rate')->nullable();
            $table->unsignedBigInteger('capping')->nullable();
            $table->unsignedTinyInteger('slab_applicable')->default(0)->index()->comment('0 for not applicable and 1 for applicable');
            $table->unsignedBigInteger('minimum_amount')->nullable();
            $table->unsignedBigInteger('maximum_amount')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('set_charge_configs');
    }
};
