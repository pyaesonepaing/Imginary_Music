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
        Schema::create('loyalty_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->enum('type', ['earn','spend','adjust']);
            $table->enum('source_type', ['order','rental','manual'])->default('manual');
            $table->unsignedBigInteger('source_id')->nullable();

            $table->decimal('points', 12, 2); // + earn, - spend
            $table->string('note')->nullable();

            $table->timestamps();

            $table->index(['source_type','source_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_transactions');
    }
};
