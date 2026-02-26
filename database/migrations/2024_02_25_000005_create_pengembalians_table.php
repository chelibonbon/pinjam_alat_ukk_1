<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained()->onDelete('cascade');
            $table->date('tanggal_pengembalian');
            $table->integer('late_days')->default(0);
            $table->decimal('late_fee', 10, 2)->default(0);
            $table->decimal('total_payment', 10, 2);
            $table->text('notes')->nullable();
            $table->string('condition')->default('good'); // good, damaged, lost
            $table->decimal('damage_fee', 10, 2)->default(0);
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengembalians');
    }
};
