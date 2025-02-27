@extends('layouts.layout_admin')

@section('content')
<div class="container">
    <h1>Gestão de Usuários</h1>

    <div class="d-flex justify-content-between mb-4">
        <!-- Search Form -->
        <form method="GET" action="{{ route('adm.user') }}" class="w-50">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Pesquisar por nome, código, BI ou email..." value="{{ $search }}">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Código</th>
                    <th>Nome</th>
                    <th>BI</th>
                    <th>Email</th>
                    <th>Tipo</th>
                    <th>Status</th>
                    <th>Imagem</th>
                    <th>Cadastrado</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $user)
                <tr>
                    <td>{{ $user->codigo_usuario }}</td>
                    <td>{{ $user->nome }}</td>
                    <td>{{ $user->n_bi ?? 'N/A' }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge
                            @switch($user->tipo_usuario)
                                @case('admin') bg-danger @break
                                @case('gestor') bg-warning text-dark @break
                                @default bg-primary
                            @endswitch">
                            {{ ucfirst($user->tipo_usuario) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $user->status ? 'bg-success' : 'bg-secondary' }}">
                            {{ $user->status ? 'Ativo' : 'Inativo' }}
                        </span>
                    </td>
                    <td>
                        @if($user->imagem_perfil)
                            <img src="{{ asset($user->imagem_perfil) }}"
                                 alt="Foto do usuário"
                                 class="rounded-circle"
                                 width="40"
                                 height="40">
                        @else
                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center"
                                 style="width: 40px; height: 40px;">
                                <i class="fas fa-user text-light"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-nowrap">
                        <!-- Ver Button -->
                        <a href="{{ route('users.show', $user->id_usuario) }}"
                           class="btn btn-sm btn-primary"
                           title="Ver detalhes">
                            <i class="fas fa-eye"></i>
                        </a>

                        <!-- Editar Button -->
                        <a href="{{ route('users.edit', $user->id_usuario) }}"
                           class="btn btn-sm btn-warning"
                           title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>

                        <!-- Apagar Button -->
                        <form method="POST"
                              action="{{ route('users.destroy', $user->id_usuario) }}"
                              class="d-inline"
                              onsubmit="return confirm('Tem certeza que deseja excluir este usuário?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-sm btn-danger"
                                    title="Excluir">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">
            Mostrando {{ $usuarios->firstItem() }} a {{ $usuarios->lastItem() }} de {{ $usuarios->total() }} registros
        </div>
        <div>
            {{ $usuarios->appends(['search' => $search])->links() }}
        </div>
    </div>
</div>
@endsection
