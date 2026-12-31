<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fornecedor;

class FornecedorController extends Controller
{
    public function index()
    {
        return view('app.fornecedor.index');
    }

    public function listar(Request $request, $msg = '')
    {
        // Aqui você pode implementar a lógica para listar os fornecedores com base nos dados do formulário
        // Por enquanto, apenas retornamos a view de listagem
        $fornecedores = Fornecedor::where('nome','like','%'.$request->input('nome').'%')
        ->where('site','like','%'.$request->input('site').'%')
        ->where('uf','like','%'.$request->input('uf').'%')
        ->where('email','like','%'.$request->input('email').'%')
        ->paginate(10);
    

        return view('app.fornecedor.listar',['fornecedores'=> $fornecedores , 'request' => $request->all(), 'msg' => $msg]);
    }
 
    public function adicionar(Request $request)
    {
        $msg = '';

        // Se o token não estiver vazio e o id estiver vazio, significa que é um novo cadastro
        if ($request->input('_token') != '' && $request->input('id') == '') {

            $regras = [
                'nome' => 'required|min:3|max:40',
                'site' => 'required',
                'uf' => 'required|size:2',
                'email' => 'required|email'
            ];
            $feedback = [
                'required' => 'O campo :attribute é obrigatório',
                'nome.min' => 'O campo nome deve ter no mínimo 3 caracteres',
                'nome.max' => 'O campo nome deve ter no máximo 40 caracteres',
                'uf.size' => 'O campo uf deve ter 2 caracteres',
                'email.email' => 'O campo email deve ser um email válido'
            ];
            $request->validate($regras, $feedback);
            Fornecedor::create($request->all());
            $msg = 'Cadastro realizado com sucesso!';
        } elseif ($request->input('_token') != '' && $request->input('id') != '') {
            // Se o token não estiver vazio e o id não estiver vazio, significa que é uma atualização existente
            $fornecedor = Fornecedor::find($request->input('id'));
            $update = $fornecedor->update($request->all());
            $msg = 'Atualização realizada com sucesso!';
            if (!$update) {
                $msg = 'Erro ao atualizar o fornecedor!';
            }
            return redirect()->route('app.fornecedor.editar', ['id' => $request->input('id'), 'msg' => $msg]);
        }

        return view('app.fornecedor.adicionar', ['msg' => $msg]);
    }

    public function editar($id, $msg = '')
    {
       
        $fornecedor = Fornecedor::find($id);
        return view('app.fornecedor.adicionar', ['fornecedor' => $fornecedor, 'msg' => $msg]);
    }

    public function excluir($id)
    {
        $fornecedor = Fornecedor::find($id);
        if ($fornecedor) {
            $fornecedor->delete();
            $msg = 'Fornecedor excluído com sucesso!';
        } else {
            $msg = 'Fornecedor não encontrado!';
        }
        return redirect()->route('app.fornecedor.listar', ['msg' => $msg]);
    }

}
