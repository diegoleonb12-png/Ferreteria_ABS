<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metodos_pago', function (Blueprint $table) {
            $table->id('id_metodo_pago');
            $table->string('nombre', 50);
            $table->string('descripcion', 255)->nullable();
        });

        Schema::create('categorias', function (Blueprint $table) {
            $table->id('id_categoria');
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
        });

        Schema::create('marcas', function (Blueprint $table) {
            $table->id('id_marca');
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
        });

        Schema::create('presentaciones', function (Blueprint $table) {
            $table->id('id_presentacion');
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
        });

        Schema::create('productos', function (Blueprint $table) {
            $table->id('id_producto');
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2)->default(0);
            $table->integer('stock')->default(0);
            $table->foreignId('id_categoria')->constrained('categorias', 'id_categoria')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_marca')->constrained('marcas', 'id_marca')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_presentacion')->constrained('presentaciones', 'id_presentacion')->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('movimientos', function (Blueprint $table) {
            $table->id('id_movimiento');
            $table->foreignId('id_producto')->constrained('productos', 'id_producto')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('tipo_mov', ['ENTRADA', 'SALIDA', 'AJUSTE']);
            $table->dateTime('fecha')->useCurrent();
            $table->integer('cantidad');
        });

        Schema::create('ventas', function (Blueprint $table) {
            $table->id('id_venta');
            $table->dateTime('fecha')->useCurrent();
            $table->foreignId('id_metodo_pago')->constrained('metodos_pago', 'id_metodo_pago')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario')->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('detalles_ventas', function (Blueprint $table) {
            $table->id('id_detalle_venta');
            $table->foreignId('id_venta')->constrained('ventas', 'id_venta')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('id_producto')->constrained('productos', 'id_producto')->restrictOnDelete()->cascadeOnUpdate();
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_ventas');
        Schema::dropIfExists('ventas');
        Schema::dropIfExists('movimientos');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('presentaciones');
        Schema::dropIfExists('marcas');
        Schema::dropIfExists('categorias');
        Schema::dropIfExists('metodos_pago');
    }
};
