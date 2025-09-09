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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->index();
            $table->string('name')->nullable()->index();
            $table->tinyInteger('sorting_priority_number')->nullable()->index();
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0 for not favourite and 1 for favourite');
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
        Schema::dropIfExists('categories');
    }
};
