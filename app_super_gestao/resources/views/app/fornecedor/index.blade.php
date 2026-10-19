@extends('app.layouts.basico')
@section('titulo', 'Fornecedor')
@section('conteudo')

<div class="fornecedor">
    <div class="titulo-pagina-2">
        <p>Fornecedor</p>
    </div>
    <div class="menu">
        <ul>
            <li><a href="{{ route('app.fornecedor.adicionar') }}">Novo</a></li>
            <li><a href="{{ route('app.fornecedor') }}">Consulta</a></li>
        </ul>

    </div>
    <div class="rodape-pagina">
        <div style="width: 30%; margin-left: auto; margin-right: auto;">
            <form method="post" action="{{ route('app.fornecedor.listar') }}">
                <input type="text" name="nome" class="borda-preta" placeholder="Nome do Fornecedor">
                <input type="text" name="site" class="borda-preta" placeholder="Site do Fornecedor">
                <input type="text" name="uf" class="borda-preta" placeholder="UF do Fornecedor">
                <input type="text" name="email" class="borda-preta" placeholder="E-mail do Fornecedor">
                <button type="submit" class="borda-preta">Pesquisar</button>
            @csrf
            </form>
        </div>
    </div>
</div>
@endsection