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
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('cns', 15)->nullable()->comment('Cartão Nacional de Saúde');
            $table->string('cep', 9)->nullable()->comment('Código de Endereçamento Postal');
            $table->timestamps();
            
            // Índices para melhor performance
            $table->index('cns');
            $table->index('cep');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
