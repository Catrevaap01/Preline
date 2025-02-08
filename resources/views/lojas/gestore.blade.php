@extends('layouts.layout_loja')
@section('content')

<div class="container mt-5">
    <h1>Usuários da Loja: {{ $store->name }}</h1>

    @if($users->isEmpty())
        <div class="alert alert-warning mt-3" role="alert">
            Não há usuários cadastrados para esta loja.
        </div>
    @else
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <a href="#" class="btn btn-primary btn-sm">Ver Detalhes</a>
                            <a href="#" class="btn btn-warning btn-sm">Editar</a>
                            <a href="#" class="btn btn-danger btn-sm">Excluir</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
