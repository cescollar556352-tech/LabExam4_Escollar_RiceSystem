<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('customer_contact')->nullable();
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');
            $table->decimal('quantity_kg', 10, 2);
            $table->decimal('price_per_kilo', 10, 2);
            $table->decimal('total_cost', 10, 2);
            $table->enum('status', ['Pending', 'Processing', 'Completed'])->default('Pending');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('orders'); }
};
