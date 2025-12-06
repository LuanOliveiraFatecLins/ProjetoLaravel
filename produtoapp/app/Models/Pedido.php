<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = ['cliente_id']; 

    public function cliente(){ 
        //1 Pedido pertence a 1 Cliente 
        return $this->belongsTo('App\Models\Cliente'); 
    } 

    public function produtos(){
        // ADICIONEI 'total' ao withPivot para que possamos acessar pivot->total
        return $this->belongsToMany(Produto::class, 'itens_pedidos')
                    ->withPivot(['quantidade', 'valor_unitario', 'total'])
                    ->withTimestamps();
    }
}