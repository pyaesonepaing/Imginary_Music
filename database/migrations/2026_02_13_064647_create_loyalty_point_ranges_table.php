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
        Schema::create('loyalty_point_ranges', function (Blueprint $table) {
            $table->id();
            $table->enum('action_type', ['purchase','rental']); // buy or rent

            $table->decimal('min_amount', 12, 2);
            $table->decimal('max_amount', 12, 2)->nullable(); // null = no limit

            $table->decimal('points_awarded', 12, 2);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['action_type','is_active']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_point_ranges');
    }
};
