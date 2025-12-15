<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nombre de la tabla: producto_proveedor
        Schema::create('producto_proveedor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                    ->constrained('productos') 
                    ->onDelete('cascade');

            $table->foreignId('provider_id')
                    ->constrained('proveedors')
                    ->onDelete('cascade');
                    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_proveedor');
    }
};