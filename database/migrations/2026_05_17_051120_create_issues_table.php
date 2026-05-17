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
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('reported_by')->constrained('users');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['Bug', 'Mejora', 'Solicitud', 'Pregunta'])->default('Bug');
            $table->enum('priority', ['Baja', 'Media', 'Alta', 'Crítica'])->default('Media');
            $table->enum('severity', ['Menor', 'Normal', 'Mayor', 'Bloqueante'])->default('Normal');
            $table->enum('status', ['Abierto', 'En progreso', 'Resuelto', 'Cerrado'])->default('Abierto');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
