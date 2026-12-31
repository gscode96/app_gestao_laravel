@extends('app.layouts.basico')
@section('titulo', 'Fornecedor')
@section('conteudo')

    <div class="fornecedor">
        <div class="titulo-pagina-2">
            <p>Fornecedor - Listar</p>
        </div>
        <div class="menu">
            <ul>
                <li><a href="{{ route('app.fornecedor.adicionar') }}">Novo</a></li>
                <li><a href="{{ route('app.fornecedor') }}">Consulta</a></li>
            </ul>

        </div>
        <div class="rodape-pagina">
            <div style="width: 90%; margin-left: auto; margin-right: auto;">
                <table border="1" width="100%">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Site</th>
                            <th>UF</th>
                            <th>Email</th>
                            <th>Excluir</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($fornecedores as $fornecedor)
                            <tr>
                                <td>{{ $fornecedor->nome }}</td>
                                <td>{{ $fornecedor->site }}</td>
                                <td>{{ $fornecedor->uf }}</td>
                                <td>{{ $fornecedor->email }}</td>
                                <td><a href="{{ route('app.fornecedor.excluir', ['id' => $fornecedor->id]) }}">Excluir</a>
                                </td>
                                <td><a href="{{ route('app.fornecedor.editar', ['id' => $fornecedor->id]) }}">Editar</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $fornecedores->appends($request)->links('pagination::bootstrap-4') }}
                <br>
                Exibindo {{ $fornecedores->count() }} de {{ $fornecedores->total() }} fornecedores.
                <br>
                @if (isset($msg) && $msg != '')
                    <p style="color: green; text-align: center">{{ $msg }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection
