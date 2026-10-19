<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
        // Aqui você pode implementar a lógica para adicionar um novo fornecedor com base nos dados do formulário
        // Por enquanto, apenas retornamos a view de adição
        return view('app.fornecedor.adicionar');
    }
}
