@extends('layout.site') 

 

@section('main') 

    <div class="container"> 

 

        <div class="table-responsive"> 

        <table class="table table-hover table-sm mt-2"> 

            <thead> 

            <tr class="table-info"> 

                <th class="info">Id</th> 

                <th class="info">Nome Fornecedor</th> 

                <th class="info">Site</th> 

                <th class="info">UF</th> 

                <th class="info">Email</th> 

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

            </tr> 

            @endforeach 

            </tbody> 

        </table> 

        </div> 

        <div class="mx-auto col-md-3"> 

            {{ $registros->appends($request)->links() }} 

        </div> 

    </div> 

 

@endsection 