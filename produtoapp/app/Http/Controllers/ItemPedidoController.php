<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemPedido;
use App\Models\Pedido;
use App\Models\Produto;

class ItemPedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::latest()->paginate(2);

        if ($pedidos->count() == 0) {
            session(['erro' => 'Nenhum Pedido Encontrado!']);
        }

        $pedido = null;
        if (session()->has('pedido')) {
            $pedido = session('pedido');
            $pedido->load('produtos');
        }

        return view('pedido.index', compact('pedidos', 'pedido'));
    }

    public function create(Pedido $pedido, $cliente_id, $cliente_nome)
    {
        session()->flash('ModalAdicionarProduto', true);
        session()->flash('pedido_id', $pedido->id);
        session()->flash('pedido', $pedido);
        session()->flash('cliente_id', $cliente_id);
        session()->flash('cliente_nome', $cliente_nome);

        return redirect()->route('item-pedido.index')->withInput();
    }

    public function store(Request $request, $pedido_id)
    {
        $request->validate([
            'produto_id'   => 'nullable|exists:produtos,id',
            'produto_nome' => 'nullable|string|min:2',
            'quantidade'   => 'required|integer|min:1'
        ]);

        if (!$request->filled('produto_id')) {
            if (!$request->filled('produto_nome')) {
                return back()->with('erro', 'Informe o produto (nome ou seleção).');
            }

            $produto = Produto::where('nome', $request->produto_nome)->first();

            if (!$produto) {
                return back()->with('erro', 'Produto não encontrado!');
            }

            $request->merge(['produto_id' => $produto->id]);
        }

        $produto = Produto::find($request->produto_id);
        if (!$produto) {
            return back()->with('erro', 'Produto não encontrado!');
        }

        $valor_unitario = $produto->preco ?? 0;
        $quantidade = (int) $request->quantidade;
        $total = $valor_unitario * $quantidade;

        ItemPedido::create([
            'pedido_id'      => $pedido_id,
            'produto_id'     => $produto->id,
            'quantidade'     => $quantidade,
            'valor_unitario' => $valor_unitario,
            'total'          => $total,
        ]);

        return back()->with('sucesso', 'Produto adicionado ao pedido!');
    }

    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}