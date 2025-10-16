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
        Schema::create('soap_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')->constrained('consultas')->onDelete('cascade');
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('profissional_id')->constrained('profissionais')->onDelete('cascade');
            $table->text('subjetivo'); // S - Subjetivo (queixas do paciente)
            $table->text('objetivo'); // O - Objetivo (exame físico, sinais vitais)
            $table->text('avaliacao'); // A - Avaliação (diagnóstico, hipóteses)
            $table->text('plano'); // P - Plano (tratamento, conduta)
            $table->text('observacoes')->nullable(); // Observações adicionais
            $table->timestamp('registrado_em');
            $table->timestamps();
            
            // Índices para melhor performance
            $table->index(['consulta_id', 'paciente_id']);
            $table->index('profissional_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soap_records');
    }
};
