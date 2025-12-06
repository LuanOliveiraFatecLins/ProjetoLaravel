<form action="{{ route('item-pedido.store', ['pedido' => session('pedido_id') ?? $pedido->id ?? '']) }}" method="POST">
    @csrf
    <div>
        <label for="produto_id">Produto</label>
        <input type="text" id="produto_nome" name="produto_nome" placeholder="digite o nome ou use autocomplete" value="{{ old('produto_nome') }}">
        <input type="hidden" id="produto_id" name="produto_id" value="{{ old('produto_id') }}">
    </div>

    <div>
        <label for="quantidade">Quantidade</label>
        <input type="number" id="quantidade" name="quantidade" min="1" value="{{ old('quantidade', 1) }}" required>
    </div>

    <div>
        <button type="submit">Adicionar</button>
    </div>

    @if(session('erro'))
        <div class="alert alert-danger">{{ session('erro') }}</div>
    @endif
    @if(session('sucesso'))
        <div class="alert alert-success">{{ session('sucesso') }}</div>
    @endif
</form>

@if(isset($pedido) && $pedido->produtos->count() > 0)
    <table border="1" cellpadding="4">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Quantidade</th>
                <th>Valor unit.</th>
                <th>Total (item)</th>
            </tr>
        </thead>
        <tbody>
            @php $somaTotal = 0; @endphp
            @foreach($pedido->produtos as $produto)
                @php
                    $q = $produto->pivot->quantidade ?? 0;
                    $vu = $produto->pivot->valor_unitario ?? 0;
                    $t = $produto->pivot->total ?? ($q * $vu);
                    $somaTotal += $t;
                @endphp
                <tr>
                    <td>{{ $produto->nome }}</td>
                    <td>{{ $q }}</td>
                    <td>{{ number_format($vu, 2, ',', '.') }}</td>
                    <td>{{ number_format($t, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><strong>Total do Pedido</strong></td>
                <td><strong>{{ number_format($somaTotal, 2, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>
@endif