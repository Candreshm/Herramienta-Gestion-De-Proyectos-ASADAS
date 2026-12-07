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
        Schema::create('auditorias', function (Blueprint $table) {
        $table->id();
        $table->foreignId('usuario_id')->constrained('users');
        $table->foreignId('proyecto_id')->nullable()->constrained('proyectos')->nullOnDelete();
        $table->string('entidad');                       // ej. Proyecto
        $table->unsignedBigInteger('entidad_id')->nullable();
        $table->string('accion');                        // aprobado, rechazado, cambio_estado, creado, editado
        $table->text('valor_anterior')->nullable();
        $table->text('valor_nuevo')->nullable();
        $table->string('direccion_ip', 45)->nullable();
        $table->boolean('critica')->default(false);
        $table->timestamps();                            // created_at = fecha y hora de la acción
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditorias');
    }
};
