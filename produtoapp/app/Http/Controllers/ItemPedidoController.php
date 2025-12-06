<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; 
use App\Models\ItemPedido; 
use App\Models\Pedido; 
use App\Models\Produto; 

class ItemPedidoController extends Controller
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

 

        //Se tiver adicionando produtos ao pedido 

        $pedido = null; 

        if (session()->has('pedido')){ 

            $pedido = session('pedido'); 

            $pedido->produtos; 

        } 

        return view('pedido.index', compact('pedidos'), compact('pedido'));    

 

    } 

 

    public function create(Pedido $pedido, $cliente_id, $cliente_nome) 

    { 

        //Coloco umaalgumas flags na Sessão Flash (só vale até a próxima requisição) 

        session()->flash('ModalAdicionarProduto',true); 

        session()->flash('pedido_id',$pedido->id); //Usado para reapresentar o Modal 

        session()->flash('pedido',$pedido); 

        session()->flash('cliente_nome',$cliente_id); 

        session()->flash('cliente_nome',$cliente_nome); //Usado para reapresentar o Modal 

 

        return redirect()->route('item-pedido.index')->withInput(); 

    } 

 

    public function store(Request $request, $pedido_id)
{
    // validar
    $request->validate([
        'produto_nome' => 'required|min:2',
        'quantidade' => 'required|integer|min:1'
    ]);

    // se produto_id não veio, procurar pelo nome
    if (!$request->produto_id) {
        $produto = Produto::where('nome', $request->produto_nome)->first();

        if (!$produto) {
            return back()->with('erro', 'Produto não encontrado!');
        }

        $request->merge(['produto_id' => $produto->id]);
    }

    $produto = Produto::find($request->produto_id);

ItemPedido::create([
    'pedido_id'     => $pedido_id,
    'produto_id'    => $produto->id,
    'quantidade'    => $request->quantidade,
    'valor_unitario'=> $produto->preco, // coloque seu campo certo
]);


    return back()->with('sucesso', 'Produto adicionado ao pedido!');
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
