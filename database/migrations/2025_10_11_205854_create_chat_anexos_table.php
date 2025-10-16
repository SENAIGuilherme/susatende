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
        Schema::create('chat_anexos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')->constrained('consultas')->onDelete('cascade');
            $table->foreignId('remetente_id')->constrained('users')->onDelete('cascade');
            $table->enum('tipo_remetente', ['paciente', 'profissional']);
            $table->string('nome_arquivo');
            $table->string('nome_original');
            $table->string('caminho_arquivo');
            $table->string('tipo_arquivo'); // image, document, video, audio, etc
            $table->string('mime_type');
            $table->bigInteger('tamanho_arquivo'); // em bytes
            $table->text('descricao')->nullable();
            $table->boolean('visualizado_paciente')->default(false);
            $table->boolean('visualizado_profissional')->default(false);
            $table->timestamp('enviado_em');
            $table->timestamps();
            
            // Índices
            $table->index(['consulta_id', 'enviado_em']);
            $table->index(['consulta_id', 'tipo_remetente']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_anexos');
    }
};
