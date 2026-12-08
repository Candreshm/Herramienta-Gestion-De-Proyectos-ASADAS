<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditorias_proyecto', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proyecto_id')
                ->nullable()
                ->constrained('proyectos')
                ->nullOnDelete();

            $table->string('accion', 100);

            $table->string('entidad', 100)
                ->nullable();

            $table->unsignedBigInteger('entidad_id')
                ->nullable();

            $table->text('descripcion');

            $table->json('datos_anteriores')
                ->nullable();

            $table->json('datos_nuevos')
                ->nullable();

            $table->foreignId('realizado_por_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->boolean('es_critica')
                ->default(false);

            $table->timestamps();

            $table->index([
                'proyecto_id',
                'created_at',
            ]);

            $table->index('accion');
            $table->index('es_critica');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditorias_proyecto');
    }
};
