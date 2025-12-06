@extends('layout.site') 

 

<!-- Este script ativa o Modal Novo Pedido 

  -- quando clicar no button Novo Pedido chama o create do Pedido Controller o qual 

  -- coloca o ModalNovoPedido na Sessão e chama esta index. Então, aqui verifico se  

  -- tem essa flag e ativo o Modal para cadastro do novo Pedido. Isso foi necessário 

  -- para limpar o formulário reapresentado com erro quando o usuário fecha o modal pelo X--> 

@if (session()->has('ModalNovoPedido')) 

  <script> 

      document.addEventListener("DOMContentLoaded", function () { 

          var modal = new bootstrap.Modal(document.getElementById("ModalNovoPedido")); 

          modal.show(); 

      }); 

  </script> 

@endif 

 

@if (session()->has('ModalAdicionarProduto')) 

  <script> 

      document.addEventListener("DOMContentLoaded", function () { 

          var modal = new bootstrap.Modal(document.getElementById("ModalAdicionarProduto")); 

          modal.show(); 

      }); 

  </script> 

@endif 

 

@if ($errors->any()) <!-- Ativa o Modal em caso de erro de Validação --> 

  <script> 

      document.addEventListener("DOMContentLoaded", function () { 

          var modal = new bootstrap.Modal(document.getElementById("{{ session('Modal') }}")); 

          modal.show(); 

      }); 

  </script> 

@endif 

 

@section('main') 

  <div class="container"> 

   

    <div class="row">   

      <div class="col-md-8">   

        <h3 class="h3 mt-2">Manutenção de Pedidos</h3> 

      </div> 

      <div class="col-md-2"> 

        <!-- Button trigger modal Cadastro Novo Pedido--> 

        <a href="{{ route('pedido.create')}}" class="btn btn-outline-primary btn-sm mb-2 mt-2" id='btnNovoPedido'> Novo Pedido </a> 

      </div> 

      <div class="col-md-2"> 

        <!-- Button para Consultar Pedido--> 

        <a href="" class="btn btn-outline-secondary btn-sm mb-2 mt-2" > Consultar</a>  

      </div>             

    </div> 

    <span> <!-- Mensagens de Erro e Sucesso --> 

          @if (session()->has('sucesso')) 

            <div class="alert alert-success"> 

                {{ session('sucesso') }} 

            </div> 

            {{ session()->forget('sucesso') }} 

          @endif 

          @if (session('erro')) 

            <div class="alert alert-danger"> 

                {{ session('erro') }} 

            </div> 

            {{ session()->forget('erro') }} 

          @endif         

    </span>           

 

    <div class="table-responsive"> 

      <table class="table table-hover table-sm mt-2"> 

        <thead> 

          <tr class="table-info"> 

            <th class="info">Id Pedido</th> 

            <th class="info">Cliente</th> 

            <th class="info">Data</th> 

            <th class="info"></th> 

          </tr> 

        </thead> 

        <tbody> 

        @foreach($pedidos as $pedido) 

          <tr> 

            <td>{{ $pedido->id }}</td> 

            <td>{{ $pedido->cliente->nome }}</td> 

            <td>{{ $pedido->created_at->format('d/m/Y') }}</td> 

           

            <td style="text-align: right;"> 

              <!-- Button trigger modal Adicionar Produtos --> 

              <a href="{{ route('item-pedido.create', [ 

                          'pedido' => $pedido->id, 

                          'cliente_id' => $pedido->cliente->id, 

                          'cliente_nome' => $pedido->cliente->nome 

                        ]) }}" 

                  class="btn btn-outline-success btn-sm mr-2" id="btnAdicionarProduto"> Adicionar Produto 

              </a> 

              <!-- Button trigger modal Editar --> 

              <button type="button" class="btn btn-outline-info btn-sm mr-2" id="btnEditarPedido" data-bs-toggle="modal" data-bs-target="#ModalEditarPedido" data-ided="{{ $pedido->id }}" data-nome="{{ $pedido->nome }}" >Editar</button> 

 

              <!-- Button trigger modal Excluir --> 

              <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#ModalExcluirPedido" data-idex="{{ $pedido->id }}" data-nomeex="{{ $pedido->nome }}">Excluir</button> 

            </td> 

          </tr> 

        @endforeach 

        </tbody> 

      </table> 

    </div> 

 

    <div class="mx-auto col-md-3"> 

      {{ $pedidos->links() }}  <!-- Exibe os links de paginação --> 

    </div> 

 

    <!-- Modal Novo Pedido --> 

    <div class="modal fade" id="ModalNovoPedido"> 

      <div class="modal-dialog modal-dialog-centered"> 

        <div class="modal-content"> 

          <div class="modal-header"> 

            <h4 class="modal-title" id="ModalNovoPedido">Cadastrar Novo Pedido</h4> 

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> 

          </div> 

          <form id="formNovoPedido" action="{{ route('pedido.store') }}"  method="post"> 

            @csrf 

             <div class="modal-body"> 

                @if ($errors->any()) 

                    <div id="msg-erros" class="alert alert-danger"> 

                        <ul> 

                            @foreach ($errors->all() as $error) 

                                <li>{{ $error }}</li> 

                            @endforeach 

                        </ul> 

                    </div> 

                @endif 

                

                <div class="mb-3 position-relative"> 

                    <label class="form-label">Nome Cliente</label> 

                    <input class="form-control" type="text" id="cliente" name="cliente_nome" value="{{ old('cliente_nome') }}" placeholder="Digite o nome do Cliente..."> 

                    <input type="hidden" name="cliente_id" id="cliente_id" value="{{ old('cliente_id') }}"> 

 

                    <div id="lista-clientes" class="list-group position-absolute w-100" style="z-index: 1000;"></div> 

                </div> 

 

             </div> 

            <div class="modal-footer"> 

              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button> 

              <button type="submit" id="btnConfirmar" class="btn btn-outline-primary">Salvar</button> 

            </div> 

          </form> 

        </div> 

      </div> 

    </div> <!-- Fim ModalNovoPedido --> 

 

    <!-- Modal Adicionar Produtos ao Pedido (Itens) --> 

    <div class="modal fade" id="ModalAdicionarProduto"> 

      <div class="modal-dialog modal-dialog-centered"> 

        <div class="modal-content"> 

          <div class="modal-header"> 

            <h4 class="modal-title" id="ModalAdicionarProduto">Adicionar Produto ao Pedido</h4> 

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> 

          </div> 

 

          <form id="formAdicionarProduto" method="post">
    @csrf


             <div class="modal-body"> 

                <h6 id="idpedidoadd">ID Pedido: </h6> 

                <h6 id="clientepedidonomeadd">Cliente: </h6> 

 

                <span> <!-- Mensagens de Erro e Sucesso --> 

                      @if (session()->has('sucesso')) 

                        <div class="alert alert-success"> 

                            {{ session('sucesso') }} 

                        </div> 

                        {{ session()->forget('sucesso') }} 

                      @endif 

                      @if (session('erro')) 

                        <div class="alert alert-danger"> 

                            {{ session('erro') }} 

                        </div> 

                        {{ session()->forget('erro') }} 

                      @endif         

                </span>              

 

                @if ($errors->any()) 

                    <div id="msg-erros-addpedido" class="alert alert-danger"> 

                        <ul> 

                            @foreach ($errors->all() as $error) 

                                <li>{{ $error }}</li> 

                            @endforeach 

                        </ul> 

                    </div> 

                @endif 

                   

                <div> 

                  <h5 class="text-center"> Itens do pedido </h5> 

                  @if (isset($pedido) && (count($pedido->produtos)>0)) 

 

                    <div class="table-responsive"> 

                      <table class="table table-hover table-sm mt-2">
    <thead>
        <tr class="table-info">
            <th>ID</th>
            <th>Nome</th>
            <th>Qtd</th>
            <th>Valor Unit.</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @php $totalGeral = 0; @endphp

        @foreach($pedido->produtos as $produto)
            @php
                $total = $produto->pivot->quantidade * $produto->pivot->valor_unitario;
                $totalGeral += $total;
            @endphp
            <tr>
                <td>{{ $produto->id }}</td>
                <td>{{ $produto->nome }}</td>
                <td>{{ $produto->pivot->quantidade }}</td>
                <td>R$ {{ number_format($produto->pivot->valor_unitario, 2, ',', '.') }}</td>
                <td>R$ {{ number_format($total, 2, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h5 class="text-end">Total Geral:  
    <strong>R$ {{ number_format($totalGeral, 2, ',', '.') }}</strong>
</h5>
 

                  @else 

                      Nenhum item cadastrado! 

                  @endif 

                </div> 

 

                <div class="mb-3 mt-5 position-relative">
                    <label class="form-label">Produto</label>
                    <input class="form-control" type="text" id="produto_nome" name="produto_nome" value="{{ old('produto_nome') }}" placeholder="Digite o nome do Produto...">
                    <input type="hidden" name="produto_id" id="produto_id" value="{{ old('produto_id') }}">
                    <input type="hidden" name="cliente_nome" id="cliente_nome" value="{{ old('cliente_nome') }}">

                    <div id="lista-produtos" class="list-group position-absolute w-100" style="z-index: 1000;"></div>
                </div>
                <div class="mb-3 mt-3">
                    <label class="form-label">Quantidade</label>
                    <input type="number" name="quantidade" class="form-control" value="1" min="1" required>
                </div>


             </div> 

              <div class="modal-footer"> 

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button> 

                <button type="submit" id="btnConfirmar" class="btn btn-outline-primary">Salvar</button> 

              </div> 

          </form> 

        </div> 

      </div> 

    </div> <!-- Fim ModalAdicionarProduto --> 

 

  </div> 

 

  <script> 

    //Aplica autofocus no campo Nome do Modal Novo Pedido 

    const modal = document.getElementById('ModalNovoPedido'); 

    modal.addEventListener('shown.bs.modal', function () { 

      document.getElementById('cliente').focus(); 

    }); 

  </script> 

 

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 

 

  <script> 

    //Passa parâmetro para o Modal Adicionar Produto ao pedido 

    $('#ModalAdicionarProduto').on('shown.bs.modal', function (event) {       

      var recipientIdPedido         = "{{ session('pedido_id') }}"; 

      var recipientNomeCliente       = "{{ session('cliente_nome') }}"; 

 

      //alert(recipientIdPedido); 

      //alert(recipientNomeCliente); 

      var modal = $(this); 

      //Pega o valor armazenado no recipient e substitui no modal onde o #id = o id do campo no modal  

      modal.find('#idpedidoadd').text("ID Pedido: " + recipientIdPedido); 

      modal.find('#clientepedidonomeadd').text("Cliente: " + recipientNomeCliente); 

      modal.find('#cliente_nome').val(recipientNomeCliente); 

 

      // Monta a URL da rota update substituindo o :id 

      var action = "{{ route('item-pedido.store', ':id') }}"; 

      action = action.replace(':id', recipientIdPedido); 

      modal.find('#formAdicionarProduto').attr('action', action); 

 

      $('#produto_nome').focus(); 

    }); 

  </script> 

 

  <script> 

    //Caixa de Busca dos Clientes no Cadastro de Novo Pedido 

    $('#cliente').on('keyup', function() { 

      let query = $(this).val(); 

      //console.log('Query:', query); 

      if (query.length >= 2) { 

        $.get('{{ route("cliente.pesquisar") }}', { q: query }, function(data) { 

             

          let lista = $('#lista-clientes'); 

          lista.empty(); 

 

          //console.log('Tipo de data:', typeof data); 

          //console.log('Conteúdo de data:', data); 

 

          data.forEach(function(cliente) { 

              lista.append( 

                  `<a href="#" class="list-group-item list-group-item-action"  

                      data-id="${cliente.id}" data-nome="${cliente.nome}"> 

                      ${cliente.nome} 

                  </a>` 

              ); 

          }); 

 

          lista.show(); 

        }); 

      } 

    }); 

 

    $(document).on('click', '#lista-clientes .list-group-item', function(e) { 

        e.preventDefault(); 

        let id = $(this).data('id'); 

        let nome = $(this).data('nome'); 

 

        $('#cliente').val(nome); 

        $('#cliente_id').val(id); 

        $('#lista-clientes').hide(); 

    }); 

  </script> 

 

  <script> 

    //Caixa de Busca dos Produtos no Adicionar Produto ao Pedido 

    $('#produto_nome').on('keyup', function() { 

        let query = $(this).val(); 

        //console.log('Query:', query); 

        if (query.length >= 2) { 

          $.get('{{ route("produto.pesquisar") }}', { q: query }, function(data) { 

               

            let lista = $('#lista-produtos'); 

            lista.empty(); 

 

            //console.log('Tipo de data:', typeof data); 

            //console.log('Conteúdo de data:', data); 

 

            data.forEach(function(produto) { 

                lista.append( 

                    `<a href="#" class="list-group-item list-group-item-action"  

                        data-id="${produto.id}" data-nome="${produto.nome}"> 

                        ${produto.nome} 

                    </a>` 

                ); 

            }); 

 

            lista.show(); 

          }); 

        } 

    }); 

 

    $(document).on('click', '#lista-produtos .list-group-item', function(e) { 

        e.preventDefault(); 

        let id = $(this).data('id'); 

        let nome = $(this).data('nome'); 

 

        $('#produto_nome').val(nome); 

        $('#produto_id').val(id); 

        $('#lista-produtos').hide(); 

    }); 

  </script> 

 

@endsection   