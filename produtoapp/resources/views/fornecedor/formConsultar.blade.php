@extends('layout.site') 

 

@section('main') 

<div class="container mt-4"> 

    <h1 class="text-center">Consultar Fornecedor</h2> 

    <div class="row"> 

        <div class="col-md-8 offset-md-2"> 

            @if ($errors->any()) 

                <div class="alert alert-danger"> 

                    <ul> 

                        @foreach ($errors->all() as $error) 

                            <li>{{ $error }}</li> 

                        @endforeach 

                    </ul> 

                </div> 

            @endif 

            <form action="/fornecedor/listar" method="post"> 

                @csrf 

                <div class="form-group"> 

                  <label for="nome" class="col-form-label">Nome Fornecedor</label> 

                  <input type="text" class="form-control" name="nome" id="nome"> 

                </div> 

 

                <div class="form-group"> 

                  <label for="site" class="col-form-label">Site do Fornecedor</label> 

                  <input type="text" class="form-control" name="site" id="site"> 

                </div> 

 

                <div class="form-group"> 

                  <label for="uf" class="col-form-label">Estado (UF)</label> 

                  <input type="text" class="form-control" name="uf" id="uf" > 

                </div>                 

 

                <div class="form-group"> 

                  <label for="email" class="col-form-label">Email</label> 

                  <input type="text" class="form-control" name="email" id="email"> 

                </div> 

                <button type="submit" class="btn btn-success btn-sm mt-2">Consultar</button> 

            </form> 

        </div> 

    </div>       

</div> 

@endsection 