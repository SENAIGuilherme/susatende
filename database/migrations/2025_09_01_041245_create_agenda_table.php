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
        Schema::create('agenda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profissional_id')->constrained('profissionais')->onDelete('cascade');
            $table->foreignId('administrador_id')->constrained('administradores')->onDelete('cascade');

            // Configurações de dias da semana (0=domingo, 1=segunda, ..., 6=sábado)
            $table->json('dias_semana'); // Ex: [1,2,3,4,5] para segunda a sexta

            // Horários de funcionamento
            $table->time('horario_inicio'); // Ex: 08:00
            $table->time('horario_fim'); // Ex: 18:00

            // Configurações de consulta
            $table->integer('duracao_consulta'); // Duração em minutos (ex: 30, 45, 60)

            // Configurações de intervalo/pausa
            $table->time('inicio_pausa')->nullable(); // Ex: 12:00
            $table->time('fim_pausa')->nullable(); // Ex: 13:00

            // Configurações adicionais
            $table->integer('intervalo_entre_consultas')->default(0); // Tempo em minutos entre consultas
            $table->boolean('ativo')->default(true);

            // Período de validade da agenda
            $table->date('data_inicio'); // A partir de quando esta agenda é válida
            $table->date('data_fim')->nullable(); // Até quando é válida (null = indefinido)

            $table->timestamps();

            // Índices para otimização
            $table->index(['profissional_id', 'ativo']);
            $table->index(['data_inicio', 'data_fim']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agenda');
    }
};
