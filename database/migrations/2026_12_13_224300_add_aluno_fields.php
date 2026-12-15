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
        Schema::table('alunos', function (Blueprint $table) {
            $table->string('cpf')->unique();
            $table->string('telefone');
            $table->text('objetivo');
            $table->text('restricoes_medicas')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alunos', function (Blueprint $table) {
            $table->dropColumn('cpf');
            $table->dropColumn('telefone');
            $table->dropColumn('objetivo');
            $table->dropColumn('restricoes_medicas');
        });
    }
};