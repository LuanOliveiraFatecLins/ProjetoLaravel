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

        Schema::create('clientes', function (Blueprint $table) { 

            $table->id(); 

            $table->string('nome'); 

            $table->timestamps(); 

        }); 

        Schema::create('pedidos', function (Blueprint $table) { 

            $table->id(); 

            $table->unsignedBigInteger('cliente_id'); 

            $table->timestamps(); 

 

            //Constraint de chave estrangeira (FK) 

            $table->foreign('cliente_id')->references('id')->on('clientes'); 

        }); 

        Schema::create('itens_pedidos', function (Blueprint $table) { 

            $table->id(); 

            $table->unsignedBigInteger('pedido_id'); 

            $table->unsignedInteger('produto_id');

            $table->integer('quantidade')->default(1);
            $table->decimal('valor_unitario', 10, 2);


            $table->timestamps(); 

 

            //Constraints de chave estrangeira (FK) 

            $table->foreign('pedido_id')->references('id')->on('pedidos'); 

            $table->foreign('produto_id')->references('id')->on('produtos'); 

        }); 

 

    } 

 

    /** 

     * Reverse the migrations. 

     */ 

    public function down(): void 

    { 

        Schema::disableForeignKeyConstraints(); 

        Schema::dropIfExists('clientes'); 

        Schema::dropIfExists('pedidos'); 

        Schema::dropIfExists('itens_pedidos'); 

        Schema::enableForeignKeyConstraints(); 

    } 
};
