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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->string('payable_type');   // 'order' or 'rental'
            $table->unsignedBigInteger('payable_id');

            $table->enum('method', ['cash','card','kpay','wavepay','other'])->default('cash');
            $table->enum('status', ['pending','paid','failed','refunded'])->default('pending');

            $table->decimal('amount', 12, 2);
            $table->string('reference')->nullable();

            $table->timestamps();

            $table->index(['payable_type', 'payable_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
