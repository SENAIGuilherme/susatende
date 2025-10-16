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
        Schema::create('anamneses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')->constrained('consultas')->onDelete('cascade');
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            
            // Dados pessoais básicos
            $table->integer('idade')->nullable();
            $table->enum('sexo', ['masculino', 'feminino', 'outro'])->nullable();
            
            // Dados clínicos e histórico
            $table->text('medicamentos_uso')->nullable();
            $table->text('alergias')->nullable();
            $table->text('cirurgias_anteriores')->nullable();
            
            // Hábitos de vida
            $table->enum('fumante', ['nao', 'sim', 'ex-fumante'])->nullable();
            $table->enum('alcool', ['nao', 'social', 'regular'])->nullable();
            $table->text('atividade_fisica')->nullable();
            
            // Sinais vitais e medidas
            $table->decimal('peso', 5, 2)->nullable();
            $table->decimal('altura', 3, 2)->nullable();
            $table->text('doencas_cronicas')->nullable();
            $table->string('pressao_arterial')->nullable();
            $table->integer('frequencia_cardiaca')->nullable();
            $table->decimal('temperatura', 4, 1)->nullable();
            $table->integer('saturacao_oxigenio')->nullable();
            
            // Sintomas e avaliação
            $table->text('sintomas_principais')->nullable();
            $table->string('inicio_sintomas', 500)->nullable();
            $table->integer('intensidade_dor')->nullable();
            $table->text('observacoes')->nullable();
            
            // Anexos de imagens
            $table->json('anexos_imagens')->nullable(); // Array com título e caminho das imagens
            
            // Campos profissionais
            $table->text('exame_fisico')->nullable();
            $table->text('hipotese_diagnostica')->nullable();
            $table->text('conduta_medica')->nullable();
            $table->text('observacoes_profissional')->nullable();
            
            // Controle temporal
            $table->timestamp('preenchida_em')->nullable();
            $table->timestamps();
            
            // Índices
            $table->index(['consulta_id', 'paciente_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anamneses');
    }
};
