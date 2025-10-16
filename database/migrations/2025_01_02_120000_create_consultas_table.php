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
        Schema::create('consultas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('profissional_id')->constrained('profissionais')->onDelete('cascade');
            $table->foreignId('especialidade_id')->constrained('especialidades')->onDelete('cascade');
            $table->date('data_consulta');
            $table->time('horario_inicio');
            $table->time('horario_fim');
            $table->enum('status', ['agendada', 'confirmada', 'em_andamento', 'concluida', 'cancelada', 'faltou'])->default('agendada');
            $table->text('observacoes_paciente')->nullable();
            $table->text('observacoes_profissional')->nullable();
            $table->text('observacoes_finais')->nullable();
            $table->timestamp('data_conclusao')->nullable();
            $table->text('resumo_ia')->nullable();
            $table->enum('tipo_consulta', ['primeira_vez', 'retorno', 'urgencia', 'rotina'])->default('primeira_vez');
            $table->decimal('valor', 10, 2)->nullable();
            $table->boolean('confirmada_paciente')->default(false);
            $table->boolean('confirmada_profissional')->default(false);
            $table->timestamp('data_agendamento')->useCurrent();
            $table->timestamp('data_cancelamento')->nullable();
            $table->string('motivo_cancelamento')->nullable();
            $table->timestamps();

            // Índices para otimização
            $table->index(['paciente_id', 'status']);
            $table->index(['profissional_id', 'data_consulta']);
            $table->index(['especialidade_id', 'data_consulta']);
            $table->index(['data_consulta', 'horario_inicio']);

            // Constraint para evitar conflitos de horário
            $table->unique(['profissional_id', 'data_consulta', 'horario_inicio'], 'unique_profissional_horario');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultas');
    }
};
