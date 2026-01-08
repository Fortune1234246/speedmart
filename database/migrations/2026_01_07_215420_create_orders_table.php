<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // Mesero
        $table->foreignId('table_id')->nullable()->constrained(); // Mesa (nullable por si es para llevar)
        $table->decimal('total', 10, 2)->default(0);
        $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
        $table->string('payment_type')->nullable(); // Efectivo, Tarjeta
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
