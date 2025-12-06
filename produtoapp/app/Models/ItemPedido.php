<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemPedido extends Model
{
    use HasFactory;

    protected $table = 'itens_pedidos'; 

    protected $fillable = [
    'pedido_id',
    'produto_id',
    'quantidade',
    'valor_unitario',
    'total',
];

}
