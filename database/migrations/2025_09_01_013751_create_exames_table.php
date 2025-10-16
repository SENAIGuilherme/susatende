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
        Schema::create('exames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('profissional_id')->constrained('profissionais')->onDelete('cascade');
            $table->foreignId('consulta_id')->nullable()->constrained('consultas')->onDelete('cascade');
            $table->date('data_exame');
            $table->string('tipo_exame'); // Laboratorial, Imagem, Cardiológico, etc.
            $table->string('nome_exame');
            $table->text('resultado');
            $table->text('valores_referencia')->nullable();
            $table->text('observacoes')->nullable();
            $table->string('arquivo_anexo')->nullable(); // Caminho para arquivo PDF/imagem
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exames');
    }
};
