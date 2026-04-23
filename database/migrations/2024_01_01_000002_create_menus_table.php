<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // e.g. Regular, Premium, Organic
            $table->decimal('price_per_kilo', 10, 2);
            $table->decimal('stock_kg', 10, 2)->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('menus'); }
};
