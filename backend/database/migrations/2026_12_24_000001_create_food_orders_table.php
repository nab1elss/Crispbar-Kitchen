<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 32)->unique();
            $table->string('type', 32)->default('order');
            $table->string('customer_name', 120);
            $table->string('customer_email', 160);
            $table->string('phone', 40)->nullable();
            $table->string('delivery_mode', 40)->nullable();
            $table->string('address', 255)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('total_amount')->default(0);
            $table->json('items_json')->nullable();
            $table->string('status', 32)->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_orders');
    }
};
