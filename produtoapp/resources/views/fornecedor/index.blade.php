@extends('layout.site') 

 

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

      <div class="col-md-9">   

        <h3 class="h3 mt-2">Manutenção de Fornecedores</h3> 

      </div> 

      <div class="col-md-3"> 

        <!-- Button trigger modal Cadastro Novo Fornecedor--> 

        <button type="button" class="btn btn-outline-primary btn-sm mb-2 mt-2" id='btnNovoFornecedor' data-bs-toggle="modal" data-bs-target="#ModalNovoFornecedor" > Novo Fornecedor </button>  

      </div>   
      
      <div class="col-md-2"> 

    <!-- Button para Consultar Fornecedor--> 

        <a href="/fornecedor/formConsultar" class="btn btn-outline-secondary btn-sm mb-2 mt-2" > Consultar</a>  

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

            <th class="info">Id</th> 

            <th class="info">Nome Fornecedor</th> 

            <th class="info">Site</th> 

            <th class="info">UF</th> 

            <th class="info">Email</th> 

            <th class="info"></th> 

          </tr> 

        </thead> 

        <tbody> 

        @foreach($registros as $registro) 

          <tr> 

            <td>{{ $registro->id }}</td> 

            <td>{{ $registro->nome }}</td> 

            <td>{{ $registro->site }}</td> 

            <td>{{ $registro->uf }}</td> 

            <td>{{ $registro->email }}</td> 

           

            <td style="text-align: right;"> 

              <!-- Button trigger modal Editar--> 

              <button type="button" class="btn btn-outline-info btn-sm mr-2" id="btnEditarFornecedor" data-bs-toggle="modal" data-bs-target="#ModalEditarFornecedor" data-ided="{{ $registro->id }}" data-nome="{{ $registro->nome }}" data-site="{{ $registro->site }}" data-uf="{{ $registro->uf }}" data-email="{{ $registro->email }}">Editar</button> 

 

              <!-- Button trigger modal Excluir--> 

              <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#ModalExcluirFornecedor" data-idex="{{ $registro->id }}" data-nomeex="{{ $registro->nome }}" data-emailex="{{ $registro->email }}">Excluir</button> 

            </td> 

          </tr> 

        @endforeach 

        </tbody> 

      </table> 

    </div> 

    <div class="mx-auto col-md-3"> 

      {{ $registros->links() }} 

    </div> 

 

    <!-- Modal Novo Fornecedor --> 

    <div class="modal fade" id="ModalNovoFornecedor"> 

      <div class="modal-dialog modal-dialog-centered"> 

        <div class="modal-content"> 

          <div class="modal-header"> 

            <h4 class="modal-title" id="ModalNovoFornecedor">Cadastrar Novo Fornecedor</h4> 

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> 

          </div> 

          <form id="formNovoFornecedor" action="/fornecedor/salvarnovo"  method="post"> 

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

                

                <div class="form-group"> 

                  <label for="nome" class="col-form-label">Nome Fornecedor</label> 

                  <input type="text" class="form-control" name="nome" id="nome" value="{{ old('nome') }}" required> 

                </div> 

 

                <div class="form-group"> 

                  <label for="site" class="col-form-label">Site do Fornecedor</label> 

                  <input type="text" class="form-control" name="site" id="site" value="{{ old('site') }}" required> 

                </div> 

 

                <div class="form-group"> 

                  <label for="uf" class="col-form-label">Estado (UF)</label> 

                  <select class="form-control" name="uf" id="uf"> 

                    <option value="Selecione" {{ old('uf') == 'Selecione' ? 'selected' : '' }} >Selecione</option> 

                    <option value="AC" {{ old('uf') == 'AC' ? 'selected' : '' }}>Acre</option> 

                    <option value="AL" {{ old('uf') == 'AL' ? 'selected' : '' }}>Alagoas</option> 

                    <option value="AP" {{ old('uf') == 'AP' ? 'selected' : '' }}>Amapá</option> 

                    <option value="AM" {{ old('uf') == 'AM' ? 'selected' : '' }}>Amazonas</option> 

                    <option value="BA" {{ old('uf') == 'BA' ? 'selected' : '' }}>Bahia</option> 

                    <option value="CE" {{ old('uf') == 'CE' ? 'selected' : '' }}>Ceará</option> 

                    <option value="DF" {{ old('uf') == 'DF' ? 'selected' : '' }}>Distrito Federal</option> 

                    <option value="ES" {{ old('uf') == 'ES' ? 'selected' : '' }}>Espírito Santo</option> 

                    <option value="GO" {{ old('uf') == 'GO' ? 'selected' : '' }}>Espírito Santo</option> 

                    <option value="MA" {{ old('uf') == 'MA' ? 'selected' : '' }}>Maranhão</option> 

                    <option value="MT" {{ old('uf') == 'MT' ? 'selected' : '' }}>Mato Grosso</option> 

                    <option value="MS" {{ old('uf') == 'MS' ? 'selected' : '' }}>Mato Grosso do Sul</option> 

                    <option value="MG" {{ old('uf') == 'MG' ? 'selected' : '' }}>Minas Gerais</option> 

                    <option value="PA" {{ old('uf') == 'PA' ? 'selected' : '' }}>Pará</option> 

                    <option value="PB" {{ old('uf') == 'PB' ? 'selected' : '' }}>Paraíba</option> 

                    <option value="PR" {{ old('uf') == 'PR' ? 'selected' : '' }}>Paraná</option> 

                    <option value="PE" {{ old('uf') == 'PE' ? 'selected' : '' }}>Pernambuco</option> 

                    <option value="PI" {{ old('uf') == 'PI' ? 'selected' : '' }}>Piauí</option> 

                    <option value="RJ" {{ old('uf') == 'RJ' ? 'selected' : '' }}>Rio de Janeiro</option> 

                    <option value="RN" {{ old('uf') == 'RN' ? 'selected' : '' }}>Rio Grande do Norte</option> 

                    <option value="RS" {{ old('uf') == 'RS' ? 'selected' : '' }}>Rio Grande do Sul</option> 

                    <option value="RO" {{ old('uf') == 'RO' ? 'selected' : '' }}>Rondônia</option> 

                    <option value="RR" {{ old('uf') == 'RR' ? 'selected' : '' }}>Roraima</option> 

                    <option value="SC" {{ old('uf') == 'SC' ? 'selected' : '' }}>Santa Catarina</option> 

                    <option value="SP" {{ old('uf') == 'SP' ? 'selected' : '' }}>São Paulo</option> 

                    <option value="SE" {{ old('uf') == 'SE' ? 'selected' : '' }}>Sergipe</option> 

                    <option value="TO" {{ old('uf') == 'TO' ? 'selected' : '' }}>Tocantins</option> 

                  </select> 

                </div>                 

 

                <div class="form-group"> 

                  <label for="email" class="col-form-label">Email</label> 

                  <input type="text" class="form-control" name="email" id="email" value="{{ old('email') }}" required> 

                </div> 

 

            </div> 

            <div class="modal-footer"> 

              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button> 

              <button type="submit" id="btnConfirmar" class="btn btn-outline-primary">Salvar</button> 

            </div> 

          </form> 

        </div> 

      </div> 

    </div> <!-- Fim ModalNovoFornecedor --> 

 

    <!-- Modal Editar Fornecedor --> 

    <div class="modal fade" id="ModalEditarFornecedor"> 

      <div class="modal-dialog modal-dialog-centered"> 

        <div class="modal-content"> 

          <div class="modal-header"> 

            <h4 class="modal-title" id="ModalEditarFornecedor">Editar Cadastro do Fornecedor</h4> 

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> 

          </div> 

          <form  id="formEditarFornecedor" action="/fornecedor/salvarEditado" method="post">   

            @csrf 

            <div class="modal-body"> 

              @if ($errors->any()) 

                <div id="msg-erros-editar" class="alert alert-danger"> 

                  <ul> 

                      @foreach ($errors->all() as $error) 

                          <li>{{ $error }}</li> 

                      @endforeach 

                  </ul> 

                </div> 

              @endif                    

             

                <input type="hidden" name="id" id="ided"> 

 

                <div class="form-group"> 

                  <label for="nome" class="col-form-label">Nome Fornecedor</label> 

                  <input type="text" class="form-control" name="nome" id="nomeed" value="{{ old('nome') }}" required> 

                </div> 

 

                <div class="form-group"> 

                  <label for="site" class="col-form-label">Site do Fornecedor</label> 

                  <input type="text" class="form-control" name="site" id="siteed" value="{{ old('site') }}" required> 

                </div> 

 

                <div class="form-group"> 

                  <label for="uf" class="col-form-label">Estado (UF)</label> 

                  <select class="form-control" name="uf" id="ufed"> 

                    <option value="AC" {{ old('uf') == 'AC' ? 'selected' : '' }}>Acre</option> 

                    <option value="AL" {{ old('uf') == 'AL' ? 'selected' : '' }}>Alagoas</option> 

                    <option value="AP" {{ old('uf') == 'AP' ? 'selected' : '' }}>Amapá</option> 

                    <option value="AM" {{ old('uf') == 'AM' ? 'selected' : '' }}>Amazonas</option> 

                    <option value="BA" {{ old('uf') == 'BA' ? 'selected' : '' }}>Bahia</option> 

                    <option value="CE" {{ old('uf') == 'CE' ? 'selected' : '' }}>Ceará</option> 

                    <option value="DF" {{ old('uf') == 'DF' ? 'selected' : '' }}>Distrito Federal</option> 

                    <option value="ES" {{ old('uf') == 'ES' ? 'selected' : '' }}>Espírito Santo</option> 

                    <option value="GO" {{ old('uf') == 'GO' ? 'selected' : '' }}>Espírito Santo</option> 

                    <option value="MA" {{ old('uf') == 'MA' ? 'selected' : '' }}>Maranhão</option> 

                    <option value="MT" {{ old('uf') == 'MT' ? 'selected' : '' }}>Mato Grosso</option> 

                    <option value="MS" {{ old('uf') == 'MS' ? 'selected' : '' }}>Mato Grosso do Sul</option> 

                    <option value="MG" {{ old('uf') == 'MG' ? 'selected' : '' }}>Minas Gerais</option> 

                    <option value="PA" {{ old('uf') == 'PA' ? 'selected' : '' }}>Pará</option> 

                    <option value="PB" {{ old('uf') == 'PB' ? 'selected' : '' }}>Paraíba</option> 

                    <option value="PR" {{ old('uf') == 'PR' ? 'selected' : '' }}>Paraná</option> 

                    <option value="PE" {{ old('uf') == 'PE' ? 'selected' : '' }}>Pernambuco</option> 

                    <option value="PI" {{ old('uf') == 'PI' ? 'selected' : '' }}>Piauí</option> 

                    <option value="RJ" {{ old('uf') == 'RJ' ? 'selected' : '' }}>Rio de Janeiro</option> 

                    <option value="RN" {{ old('uf') == 'RN' ? 'selected' : '' }}>Rio Grande do Norte</option> 

                    <option value="RS" {{ old('uf') == 'RS' ? 'selected' : '' }}>Rio Grande do Sul</option> 

                    <option value="RO" {{ old('uf') == 'RO' ? 'selected' : '' }}>Rondônia</option> 

                    <option value="RR" {{ old('uf') == 'RR' ? 'selected' : '' }}>Roraima</option> 

                    <option value="SC" {{ old('uf') == 'SC' ? 'selected' : '' }}>Santa Catarina</option> 

                    <option value="SP" {{ old('uf') == 'SP' ? 'selected' : '' }}>São Paulo</option> 

                    <option value="SE" {{ old('uf') == 'SE' ? 'selected' : '' }}>Sergipe</option> 

                    <option value="TO" {{ old('uf') == 'TO' ? 'selected' : '' }}>Tocantins</option> 

                  </select> 

                </div>                 

 

                <div class="form-group"> 

                  <label for="email" class="col-form-label">Email</label> 

                  <input type="text" class="form-control" name="email" id="emailed" value="{{ old('email') }}" required> 

                </div> 

            </div> 

            <div class="modal-footer"> 

              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button> 

              <button type="submit" class="btn btn-outline-primary">Confirmar</button> 

            </div> 

        </form> 

        </div> 

      </div> 

    </div>  <!--Fim ModalEditarFornecedor -->     

 

    <!-- Modal Excluir Fornecedor --> 

    <div class="modal fade" id="ModalExcluirFornecedor"> 

      <div class="modal-dialog modal-dialog-centered"> 

        <div class="modal-content"> 

          <div class="modal-header"> 

            <h4 class="modal-title">Confirma Exclusão do Fornecedor?</h4> 

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> 

          </div> 

          <form  id="formExcluirUsuario" action="/fornecedor/excluir" method="post"> 

            @csrf 

            <div class="modal-body"> 

                @if ($errors->any()) 

                    <div id="msg-erros-excluir" class="alert alert-danger"> 

                    <ul> 

                        @foreach ($errors->all() as $error) 

                            <li>{{ $error }}</li> 

                        @endforeach 

                    </ul> 

                    </div> 

                @endif               

                <div class="form-group"> 

                    <input type="hidden" name="id" id="idex"> 

                </div> 

 

                <div class="form-group"> 

                    <label for="nomeex" class="col-form-label">Nome Fornecedor</label> 

                    <input type="text" class="form-control" name="nome" id="nomeexshow" readonly> 

                </div> 

 

                <div class="form-group"> 

                    <label for="emailex" class="col-form-label">Email Fornecedor</label> 

                    <input type="text" class="form-control" name="email" id="emailexshow" readonly> 

                </div>     

            </div> 

            <div class="modal-footer"> 

              <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancelar</button>                     

              <button type="submit" id="btnExcluir" name="btnExcluir" value="btnExcluir" class="btn btn-outline-danger">Confirmar</button> 

            </div> 

          </form> 

        </div> 

      </div> 

    </div> <!--Fim ModalExcluirFornecedor --> 

  </div> 

 

  <script> 

    //Aplica autofocus no campo Nome do Modal Novo Fornecedor 

    const modal = document.getElementById('ModalNovoFornecedor'); 

    modal.addEventListener('shown.bs.modal', function () { 

      document.getElementById('nome').focus(); 

    }); 

  </script> 

 

  <script> 

    //Passa parâmetro para o Modal Editar Fornecedor 

    $('#ModalEditarFornecedor').on('shown.bs.modal', function (event) {       

      if (event.relatedTarget) { // Modal foi aberto por um clique em botão Editar   

        var button = $(event.relatedTarget); //Botão que ativou o Modal 

        var recipientid      = button.data('ided'); 

        var recipientNome       = button.data('nome'); 

        var recipientSite       = button.data('site'); 

        var recipientUf       = button.data('uf'); 

        var recipientEmail      = button.data('email');   

         

        // Remove a div de mensagens de erro dentro do Modal 

        const mensagensErro = document.querySelector('#msg-erros-editar'); 

        if (mensagensErro) { 

            mensagensErro.remove(); 

        } 

      }else{ 

        var recipientid         = "{{ old('id') }}"; 

        var recipientNome       = "{{ old('nome') }}"; 

        var recipientSite       = "{{ old('site') }}"; 

        var recipientUf       = "{{ old('uf') }}"; 

        var recipientEmail      = "{{ old('email') }}"; 

      } 

      //alert(recipientid); 

      //alert(recipientNome); 

      var modal = $(this); 

      //Pega o valor armazenado no recipient e substitui no modal onde o #id = o id do campo no modal  

      modal.find('#ided').val(recipientid); 

      modal.find('#nomeed').val(recipientNome); 

      modal.find('#siteed').val(recipientSite); 

      modal.find('#ufed').val(recipientUf); 

      modal.find('#emailed').val(recipientEmail); 

      $('#nomeed').focus(); 

    }); 

  </script> 

 

<script> 

    //Passa parâmetro para o Modal Excluir Fornecedor 

    $('#ModalExcluirFornecedor').on('shown.bs.modal', function (event) {       

      if (event.relatedTarget) { // Modal foi aberto por um clique em botão Excluir  

        var button = $(event.relatedTarget); //Botão que ativou o Modal 

        var recipientid      = button.data('idex'); 

        var recipientNome       = button.data('nomeex'); 

        var recipientEmail       = button.data('emailex'); 

         

        // Remove a div de mensagens de erro dentro do Modal 

        const mensagensErro = document.querySelector('#msg-erros-excluir'); 

        if (mensagensErro) { 

            mensagensErro.remove(); 

        } 

      }else{  //Modal aberto automaticamente para reapresentação do Formulário 

        var recipientid         = "{{ old('id') }}"; 

        var recipientNome       = "{{ old('nome') }}"; 

        var recipientEmail       = "{{ old('email') }}"; 

      } 

      //alert(recipientid); 

      //alert(recipientNome); 

      var modal = $(this); 

      //Pega o valor armazenado no recipient e substitui no modal onde o #id = o id do campo no modal  

      modal.find('#idex').val(recipientid); 

      modal.find('#nomeexshow').val(recipientNome); 

      modal.find('#emailexshow').val(recipientEmail); 

    }); 

  </script> 

 

@endsection   