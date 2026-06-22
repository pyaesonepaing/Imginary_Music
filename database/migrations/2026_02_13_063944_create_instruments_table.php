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
        Schema::create('instruments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            // null = company-owned, not null = vendor-owned
            $table->foreignId('vendor_id')->nullable()->constrained('vendor_profiles')->nullOnDelete();

            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->text('description')->nullable();

            $table->boolean('is_for_sale')->default(false);
            $table->boolean('is_for_rent')->default(true);

            $table->decimal('sale_price', 12, 2)->nullable();
            $table->decimal('rental_price_per_day', 12, 2)->nullable();

            $table->enum('status', ['available','rented','sold','maintenance','inactive'])->default('available');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instruments');
    }
};
