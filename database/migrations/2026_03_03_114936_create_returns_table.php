<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('returns', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Return can be for order or rental (polymorphic like payments)
            $table->string('returnable_type'); // App\Models\Order or App\Models\Rental
            $table->unsignedBigInteger('returnable_id');

            $table->dateTime('requested_at')->nullable();
            $table->dateTime('received_at')->nullable();   // when org receives the item
            $table->dateTime('inspected_at')->nullable();  // after inspection

            $table->enum('condition', ['no damaged','damaged','missing_parts'])->nullable();

            $table->enum('status', [
                'requested',     // customer requested return
                'approved',      // admin approved return
                'in_transit',    // customer sending back
                'received',      // org received item
                'inspected',     // checked
                'completed',     // done
                'rejected'       // refused
            ])->default('requested');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['returnable_type', 'returnable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};