<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\Fornecedor;

class FornecedorController extends Controller
{
    public function index(){ 

 

        $registros = Fornecedor::Paginate(2); 

        if ($registros->count()==0){ 

            session(['erro' => 'Nenhum Fornecedor Encontrado!']); 

        } 

        return view('fornecedor.index', compact('registros')); 

 

    } 

 

    public function salvarNovo(Request $req){ 

 

        //Coloco uma flag na Sessão Flash (só vale até a próxima requisição) para 

        //indicar qual modal na view deve ser reaberto caso aconteça erro de validação 

        session()->flash('Modal','ModalNovoFornecedor');         

 

        $req->validate([ 

            'nome' => 'required|min:3|max:255', 

            'site' => 'required', 

            'uf' => 'required|min:2|max:2', 

            'email' => 'email', 

            ], [ 

            'nome.*' => 'O campo Nome é obrigatório e deve ter no mínimo 3 e no máximo 255 caracteres!', 

            'site.required' => 'O campo Site é obrigatório!', 

            'uf.*' => 'O campo UF é obrigatório e deve ter 2 caracteres!', 

            'email.*' => 'O campo E-mail não foi preenchido corretamente!' 

            ] 

        ); 

 

        //Grava os dados no Banco 

        Fornecedor::create($req->all());   

         

        return redirect('/fornecedor')->with('sucesso', 'Fornecedor gravado com sucesso!');     

    } 

 

    public function salvarEditado(Request $req){ 

        //Coloco uma flag na Sessão Flash (só vale até a próxima requisição) 

        // Para indicar qual modal na view deve ser reaberto caso aconteça erro de validação 

        session()->flash('Modal','ModalEditarFornecedor'); 

 

        // Validação com mensagens personalizadas 

        $req->validate([ 

            'nome' => [ 

                'required', 

                'min:3', 

                'max:255', 

                Rule::unique('fornecedores','nome')->ignore($req->id), 

                ], 

            'site' => 'required', 

            'uf' => 'required|min:2|max:2',             

            ], [ 

                'nome.min' => 'O campo Nome é obrigatório e deve ter no mínimo 3 e no máximo 255 caracteres!', 

                'nome.max' => 'O campo Nome é obrigatório e deve ter no mínimo 3 e no máximo 255 caracteres!', 

                'nome.unique' => 'Já existe um Fornecedor cadastrado com este Nome!', 

                'site.required' => 'O campo Site é obrigatório!', 

                'uf.*' => 'O campo UF é obrigatório e deve ter 2 caracteres!', 

                'email.*' => 'O campo E-mail não foi preenchido corretamente!' 

            ] 

        ); 

 

        ///Atualiza os dados no Banco 

        Fornecedor::find($req->input('id'))->update($req->all());   

 

        return redirect('/fornecedor')->with('sucesso', 'Fornecedor Atualizado.');     

    } 

 

    public function excluir(Request $req){ 

        //Coloco uma flag na Sessão Flash (só vale até a próxima requisição) 

        // Para indicar qual modal na view deve ser reaberto caso aconteça erro de validação 

        session()->flash('Modal','ModalExcluirFornecedor'); 

 

        // Validação com mensagens personalizadas 

        $validator = Validator::make($req->all(), [ 

            'id' => 'required', 

            'email' => 'required|max:255', 

            'nome' => 'required|max:255', 

            ], [ 

            'id.required' => 'Id do Fornecedor é necessário!', 

            'email.*' => 'O campo Email é obrigatório e deve ter no máximo 255 caracteres!', 

            'nome.*' => 'O campo Nome é obrigatório e deve ter no máximo 255 caracteres!', 

        ] 

        ); 

 

        //Validação se existe um Fornecedor com estes id, email e nome, pois embora estes dados 

        // não sejam editáveis na interface, o usuário pode utilizar F12 e alterá-los 

        $validator->after(function ($validator) use ($req) { 

            $existe = Fornecedor::where('id', $req->id) 

                          ->where('email', $req->email) 

                          ->where('nome', $req->nome) 

                          ->exists(); 

     

            if (! $existe) { 

                $validator->errors()->add('fornecedornaoexiste', 'Não existe um Fornecedor com essas informações!'); 

            } 

        }); 

     

        if ($validator->fails()) { 

            return redirect()->back() 

                             ->withErrors($validator) 

                             ->withInput(); 

        }         

 

        //Passou pelas Validações, então exclui o Fornecedor 

        Fornecedor::find($req->input('id'))->delete(); 

 

        return redirect('/fornecedor')->with('sucesso', 'Fornecedor Excluído.');     

    }     


    public function listar(Request $req){ 

         

        $registros = Fornecedor::where('nome','like','%'.$req->input('nome').'%') 

            ->where('site','like','%'.$req->input('site').'%') 

            ->where('uf','like','%'.$req->input('uf').'%') 

            ->where('email','like','%'.$req->input('email').'%') 

            ->Paginate(2);  

 

        return view('fornecedor.listar',['registros'=>$registros,'request'=>$req->all()]); 

    } 

    public function pesquisar(Request $request){ 

        $termo_busca = $request->get('q'); 

        $results = Fornecedor::where('nome', 'like', "%{$termo_busca}%") 

                    ->select('id', 'nome') 

                    ->orderBy('nome') 

                    ->limit(10) 

                    ->get(); 

 

        return response()->json($results); 

    } 

        public function visualizar(Fornecedor $fornecedor){ 

     

        //dd($fornecedor); 
        return view('fornecedor.visualizar',compact('fornecedor')); 

 

    } 
}
