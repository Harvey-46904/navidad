<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pregunta_reserva', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_reserva')
                ->constrained('reservas')
                ->cascadeOnDelete();

            $table->foreignId('id_pregunta')
                ->constrained('preguntas')
                ->cascadeOnDelete();

            $table->unique(['id_reserva', 'id_pregunta']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregunta_reserva');
    }
};