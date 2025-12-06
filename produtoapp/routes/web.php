<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\LoginController;
use App\Http\Middleware\Autenticacao;
use App\Http\Middleware\Permissao;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ClienteController; 
use App\Http\Controllers\PedidoController; 
use App\Http\Controllers\ItemPedidoController; 

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/',[HomeController::class,'index']);
    Route::get('/home',[HomeController::class,'index'])->name('home');
    Route::get('/produto/listar',[ProdutoController::class,'listar']);
    Route::get('/produto/cadastrar',[ProdutoController::class,'cadastrar']);
    Route::post('/produto/salvar',[ProdutoController::class,'salvar']);
    Route::get('/produto/editar/{id}',[ProdutoController::class,'editar']);
    Route::post('/produto/atualizar',[ProdutoController::class,'atualizar']);
    Route::get('/produto/confirmaExcluir/{id}/{nome}', function($id, $nome){
        return view('produto.confirmaExcluir', ['id' => $id, 'nome' => $nome]);
    });
    Route::delete('/produto/excluir/{id}',[ProdutoController::class,'excluir']);
    Route::get('/produto/pesquisar', [ProdutoController::class, 'pesquisar'])->name('produto.pesquisar'); 
    

    Route::middleware(Permissao::class.':Normal')->group(function () {
        Route::get('/produto/cadastrar',[ProdutoController::class,'cadastrar']);
        Route::post('/produto/salvar',[ProdutoController::class,'salvar']);
        Route::get('/produto/editar/{id}',[ProdutoController::class,'editar']);
        Route::post('/produto/atualizar',[ProdutoController::class,'atualizar']);
        Route::get('/produto/confirmaExcluir/{id}/{nome}', function($id, $nome){
            return view('produto.confirmaExcluir', ['id' => $id, 'nome' => $nome]);
        });
        Route::delete('/produto/excluir/{id}',[ProdutoController::class,'excluir']);
        Route::get('/produto/pesquisar', [ProdutoController::class, 'pesquisar'])->name('produto.pesquisar'); 
    });
    Route::middleware(Permissao::class.':Admin')->group(function () {
        Route::get('/user',[UserController::class,'index']);
        Route::post('/user/salvarnovo',[UserController::class,'salvarnovo']);
        Route::post('/user/salvarEditado',[UserController::class,'salvarEditado']);
        Route::post('/user/atualizarSenha',[UserController::class,'atualizarSenha']);
        Route::post('/user/excluir',[UserController::class,'excluir']);
    }); 

    Route::get('/fornecedor',[FornecedorController::class,'index']);
    Route::post('/fornecedor/salvarnovo',[FornecedorController::class,'salvarnovo']);
    Route::post('/fornecedor/salvarEditado',[FornecedorController::class,'salvarEditado']);
    Route::post('/fornecedor/excluir',[FornecedorController::class,'excluir']);
    Route::get('/fornecedores/pesquisar', [FornecedorController::class, 'pesquisar'])->name('fornecedores.pesquisar'); 
    Route::get('/fornecedores/visualizar/{fornecedor}', [FornecedorController::class, 'visualizar'])->name('fornecedores.visualizar'); 
    Route::get('/fornecedor/formConsultar', function(){ 
        return view('fornecedor.formConsultar'); 
    }); 
    Route::post('/fornecedor/listar',[FornecedorController::class,'listar']); 
    Route::get('/fornecedor/listar',[FornecedorController::class,'listar']); 

    Route::get('/cliente/pesquisar', [ClienteController::class, 'pesquisar'])->name('cliente.pesquisar'); 
    Route::resource('cliente',ClienteController::class); 
    Route::resource('pedido',PedidoController::class); 

    // Relatório: formulário e envio para listar todos os pedidos de um Cliente
    Route::get('/pedido/relatorio', [\App\Http\Controllers\PedidoController::class, 'relatorioForm'])->name('pedido.relatorio.form');
    Route::post('/pedido/relatorio', [\App\Http\Controllers\PedidoController::class, 'relatorioResultado'])->name('pedido.relatorio.resultado');

    //Route::resource('item-pedido',ItemPedidoController::class); 
    Route::post('/item-pedido/store/{pedido}',[ItemPedidoController::class,'store'])->name('item-pedido.store'); 
    Route::get('/item-pedido/create/{pedido}/{cliente_id}/{cliente_nome}', [ItemPedidoController::class, 'create'])->name('item-pedido.create'); 
    Route::get('/item-pedido',[ItemPedidoController::class,'index'])->name('item-pedido.index'); 
    

});


require __DIR__.'/auth.php';