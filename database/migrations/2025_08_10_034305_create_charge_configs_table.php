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
        Schema::create('charge_configs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable();
            $table->string('name')->nullable()->index();
            $table->unsignedTinyInteger('status')->default(1)->index()->comment('1 for active and 0 for inactive');
            $table->unsignedTinyInteger('is_default')->default(1)->index()->comment('1 for default and 0 for not default');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charge_configs');
    }
};
