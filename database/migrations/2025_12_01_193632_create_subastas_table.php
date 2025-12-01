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
    Schema::create('subastas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('lote_id')->constrained()->onDelete('cascade');
        $table->decimal('precio_base', 10, 2);
        $table->dateTime('inicio');
        $table->dateTime('fin');
        $table->enum('estado', ['pendiente', 'activa', 'finalizada'])->default('pendiente');
        $table->foreignId('ganador_id')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subastas');
    }
};
