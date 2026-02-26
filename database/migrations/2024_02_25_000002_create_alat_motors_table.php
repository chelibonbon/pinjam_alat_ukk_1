<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat_motors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->foreignId('kategori_id')->constrained('kategoris');
            $table->text('description')->nullable();
            $table->integer('stock')->default(1);
            $table->integer('available')->default(1);
            $table->decimal('daily_rate', 10, 2);
            $table->decimal('late_fee_per_day', 10, 2);
            $table->string('image')->nullable();
            $table->enum('status', ['available', 'maintenance', 'unavailable'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_motors');
    }
};
