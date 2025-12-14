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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('laundry_service_id')->constrained()->onDelete('restrict');
            $table->decimal('quantity', 8, 2);
            $table->decimal('total_price', 10, 2);
            $table->enum('status', ['pending', 'in_process', 'ready_for_delivery', 'completed', 'cancelled'])->default('pending');
            $table->dateTime('pickup_date')->nullable();
            $table->dateTime('delivery_date')->nullable();
            $table->string('delivery_address')->nullable();
            $table->text('special_instructions')->nullable();
            $table->boolean('is_paid')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
