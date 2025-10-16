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
        Schema::create('bloqueios_agenda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profissional_id')->constrained('profissionais')->onDelete('cascade');
            $table->foreignId('administrador_id')->nullable()->constrained('administradores')->onDelete('set null');
            $table->date('data_bloqueio')->nullable();
            $table->date('data_inicio')->nullable();
            $table->date('data_fim')->nullable();
            $table->text('motivo');
            $table->enum('status', ['pendente', 'aprovado', 'negado', 'cancelado'])->default('pendente');
            $table->text('observacoes_admin')->nullable();
            $table->timestamp('data_solicitacao');
            $table->timestamp('data_resposta')->nullable();
            $table->timestamps();
            
            // Índices para melhor performance
            $table->index(['profissional_id', 'data_bloqueio']);
            $table->index(['profissional_id', 'data_inicio', 'data_fim']);
            $table->index(['status', 'data_solicitacao']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bloqueios_agenda');
    }
};
