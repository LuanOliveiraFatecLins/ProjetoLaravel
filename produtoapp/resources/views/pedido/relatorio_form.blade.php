<form action="{{ route('pedido.relatorio.resultado') }}" method="POST">
    @csrf
    <div>
        <label for="cliente_nome">Nome do Cliente</label>
        <input id="cliente_nome" name="cliente_nome" type="text" value="{{ old('cliente_nome') }}" required>
        <button type="submit">Gerar Relatório</button>
    </div>
    @if(session('erro'))
        <div class="alert alert-danger">{{ session('erro') }}</div>
    @endif
</form>

<h2>Relatório de Pedidos do Cliente: {{ $cliente->nome }}</h2>

@if($pedidos->isEmpty())
    <p>Este cliente não possui pedidos.</p>
@else
    @foreach($pedidos as $pedido)
        <h3>Pedido #{{ $pedido->id }} — Criado em: {{ $pedido->created_at->format('d/m/Y') }}</h3>

        @if($pedido->produtos->isEmpty())
            <p>Sem produtos neste pedido.</p>
        @else
            <table border="1" cellpadding="4" cellspacing="0">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Quantidade</th>
                        <th>Valor Unitário</th>
                        <th>Total (item)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $somaPedido = 0; @endphp
                    @foreach($pedido->produtos as $produto)
                        @php
                            $q = $produto->pivot->quantidade ?? 0;
                            $vu = $produto->pivot->valor_unitario ?? 0;
                            $t = $produto->pivot->total ?? ($q * $vu);
                            $somaPedido += $t;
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
                        <td><strong>{{ number_format($somaPedido, 2, ',', '.') }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        @endif
    @endforeach
@endif