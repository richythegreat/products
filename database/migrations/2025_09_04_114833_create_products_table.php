<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');                       // obligāts
            $table->text('description')->nullable();      // nav obligāts
            $table->decimal('price', 10, 2)->default(0);  // obligāts (>=0)
            $table->string('status')->default('active');  // active|inactive|draft
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('products');
    }
};
