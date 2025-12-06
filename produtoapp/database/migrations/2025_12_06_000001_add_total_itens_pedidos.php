<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('itens_pedidos', function (Blueprint $table) {
            if (!Schema::hasColumn('itens_pedidos', 'total')) {
                $table->decimal('total', 10, 2)->nullable()->default(0)->after('valor_unitario');
            }
        });
    }

    public function down()
    {
        Schema::table('itens_pedidos', function (Blueprint $table) {
            if (Schema::hasColumn('itens_pedidos', 'total')) {
                $table->dropColumn('total');
            }
        });
    }
};