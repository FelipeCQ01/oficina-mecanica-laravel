<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Antes, excluir um mecânico apagava os serviços dele em cascata.
     * Agora o próprio banco impede a exclusão.
     */
    public function up(): void
    {
        Schema::table('servicos', function (Blueprint $table) {
            $table->dropForeign(['mecanico_id']);
            $table->foreign('mecanico_id')->references('id')->on('mecanicos')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('servicos', function (Blueprint $table) {
            $table->dropForeign(['mecanico_id']);
            $table->foreign('mecanico_id')->references('id')->on('mecanicos')->cascadeOnDelete();
        });
    }
};
