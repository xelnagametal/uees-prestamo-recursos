<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // create_categorias_table
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // create_recursos_table
        Schema::create('recursos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('estado', ['disponible', 'prestado', 'mantenimiento'])->default('disponible');
            $table->foreignId('categoria_id')->constrained();
            $table->timestamps();
        });

        // create_usuarios_table
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email')->unique();
            $table->string('telefono')->nullable();
            $table->timestamps();
        });

        // create_prestamos_table
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recurso_id')->constrained();
            $table->foreignId('usuario_id')->constrained();
            $table->date('fecha_prestamo');
            $table->date('fecha_devolucion_prevista');
            $table->date('fecha_devolucion_real')->nullable();
            $table->enum('estado', ['activo', 'devuelto', 'vencido'])->default('activo');
            $table->timestamps();
        });

        // create_reservas_table
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recurso_id')->constrained();
            $table->foreignId('usuario_id')->constrained();
            $table->date('fecha_reserva');
            $table->date('fecha_expiracion');
            $table->timestamps();
        });

        // create_multas_table
        Schema::create('multas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prestamo_id')->constrained();
            $table->decimal('monto', 8, 2);
            $table->boolean('pagada')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('multas');
        Schema::dropIfExists('reservas');
        Schema::dropIfExists('prestamos');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('recursos');
        Schema::dropIfExists('categorias');
    }
};
