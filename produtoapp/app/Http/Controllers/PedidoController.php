<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule; 
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\Log; 
use App\Models\Pedido; 
use App\Models\Cliente;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() 

    { 

        $pedidos = Pedido::latest()->Paginate(2); 

        if ($pedidos->count()==0){ 

            session(['erro' => 'Nenhum Pedido Encontrado!']); 

        } 

        return view('pedido.index', compact('pedidos'));    

    } 

 

    public function create() 

    { 

        //Coloco uma flag na Sessão Flash (só vale até a próxima requisição) 

        // Para indicar qual modal na view deve ser aberto 

        session()->flash('ModalNovoPedido',true); 

        return redirect()->route('pedido.index')->withInput(); 

    } 

 

    public function store(Request $request)
{
    session()->flash('ModalNovoPedido', true);

    $request->validate([
        'cliente_nome' => [
            'required',
            'min:3',
            'max:255',
            'exists:clientes,nome',
        ],
    ]);

    session()->forget('ModalNovoPedido');

    // 1. Buscar o cliente pelo nome
    $cliente = Cliente::where('nome', $request->cliente_nome)->first();

    // 2. Criar o pedido corretamente
    Pedido::create([
        'cliente_id' => $cliente->id
    ]);

    return redirect()
        ->route('pedido.index')
        ->with('success', 'Pedido cadastrado com sucesso!');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
