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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('manufacturer'); // Fabricante / Laboratório
            $table->string('batch');        // Lote
            $table->date('expiration_date'); // Data de Validade
            $table->integer('quantity');     // Quantidade em estoque
            $table->integer('min_quantity')->default(5); // Estoque mínimo para alerta
            $table->decimal('price', 10, 2); // Preço unitário
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
