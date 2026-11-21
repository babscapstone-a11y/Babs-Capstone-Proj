<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * History of a dish's RTC servings being used up by orders: one row each time the kitchen
 * starts preparing an order (servings used) or reverts it (servings returned), with the
 * servings before and after — e.g. Menudo 35 → 25 for an order of 10. Shown in the
 * Inventory Report's transactions next to stock-ins, conversions and adjustments, which
 * keep their before/after the same way.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rtc_serving_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained('menu_items')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->enum('movement_type', ['used', 'returned']);
            $table->unsignedInteger('servings');
            $table->decimal('previous_servings', 12, 4);
            $table->decimal('new_servings', 12, 4);
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['menu_item_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rtc_serving_movements');
    }
};
