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
        Schema::create('historico_clinico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('profissional_id')->nullable()->constrained('profissionais')->onDelete('set null');
            $table->date('data_consulta');
            $table->string('tipo_consulta')->default('Consulta Geral'); // Consulta, Exame, Retorno, etc.
            $table->text('diagnostico')->nullable();
            $table->text('observacoes')->nullable();
            $table->text('medicamentos')->nullable();
            $table->text('exames_solicitados')->nullable();
            $table->text('procedimentos')->nullable();
            $table->decimal('peso', 5, 2)->nullable(); // peso em kg
            $table->integer('altura')->nullable(); // altura em cm
            $table->string('pressao_arterial')->nullable(); // ex: 120/80
            $table->decimal('temperatura', 4, 1)->nullable(); // temperatura em °C
            $table->decimal('frequencia_cardiaca', 5, 2)->nullable(); // frequência cardíaca
            $table->decimal('saturacao_oxigenio', 5, 2)->nullable(); // saturação de oxigênio
            $table->text('anexos_imagens')->nullable(); // anexos de imagens
            $table->text('resumo_ia')->nullable(); // resumo gerado por IA
            $table->text('transcricoes')->nullable(); // transcrições
            $table->text('dados_anamnese')->nullable(); // dados da anamnese
            $table->text('retornos_agendados')->nullable(); // retornos agendados
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historico_clinico');
    }
};
