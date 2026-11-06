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

    public function listar(Request $request)
    {
        // Aqui você pode implementar a lógica para listar os fornecedores com base nos dados do formulário
        // Por enquanto, apenas retornamos a view de listagem
        return view('app.fornecedor.listar');
    }
 
    public function adicionar(Request $request)
    {
        $msg = '';
        if ($request->input('_token') != '') {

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
        }

        return view('app.fornecedor.adicionar', ['msg' => $msg]);
    }

}
