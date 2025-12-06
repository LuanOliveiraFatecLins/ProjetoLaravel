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
    Schema::table('produtos', function (Blueprint $table) {

        // cria a coluna
        $table->unsignedInteger('fornecedor_id')->after('id');

        // cria a foreign key
        $table->foreign('fornecedor_id')
              ->references('id')
              ->on('fornecedores')
              ->onDelete('restrict');
    });
}

public function down(): void
{
    Schema::table('produtos', function (Blueprint $table) {

        $table->dropForeign(['fornecedor_id']);
        $table->dropColumn('fornecedor_id');
    });
}

};
