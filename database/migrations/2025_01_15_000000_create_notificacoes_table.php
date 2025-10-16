<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Migration consolidada para o sistema de notificações.
     * Esta migration substitui e consolida todas as funcionalidades
     * das migrations de notificações anteriores.
     */
    public function up(): void
    {
        // Remover tabelas antigas se existirem
        Schema::dropIfExists('notificacoes_app');
        Schema::dropIfExists('notifications');
        
        // Criar tabela principal de notificações
        Schema::create('notificacoes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('titulo');
            $table->text('mensagem');
            $table->string('tipo')->default('info'); // info, success, warning, error, consulta_agendada, consulta_cancelada, lembrete_consulta
            $table->boolean('lida')->default(false);
            $table->string('url')->nullable(); // URL para redirecionamento opcional
            $table->json('dados_extras')->nullable(); // Dados adicionais em JSON
            $table->timestamp('read_at')->nullable(); // Timestamp de quando foi lida (compatibilidade com Laravel Notifications)
            $table->timestamps();
            
            // Chaves estrangeiras e índices
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['user_id', 'lida']);
            $table->index(['user_id', 'tipo']);
            $table->index('created_at');
            $table->index('read_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificacoes');
    }
};
