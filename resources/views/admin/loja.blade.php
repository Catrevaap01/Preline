@extends('layouts.layout_admin')

@section('content')
<div class="container">
    <h1>Gestão de Lojas</h1>

    <div class="d-flex justify-content-between mb-4">
        <!-- Search Form -->
        <form method="GET" action="{{ route('lojas.index') }}" class="w-50">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Pesquisar..." value="{{ $search }}">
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
                    <th>NIF</th>
                    <th>Status</th>
                    <th>Descrição</th>
                    <th>Imagem</th>
                    <th>Cadastrado em</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lojas as $loja)
                <tr>
                    <td>{{ $loja->codigo_loja }}</td>
                    <td>{{ $loja->nome }}</td>
                    <td>{{ $loja->NIF }}</td>
                    <td>
                        <span class="badge {{ $loja->status ? 'bg-success' : 'bg-danger' }}">
                            {{ $loja->status ? 'Ativa' : 'Inativa' }}
                        </span>
                    </td>
                    <td>{{ Str::limit($loja->descricao, 50) }}</td>
                    <td>
                        @if($loja->imagem_perfil)
                            <img src="{{ asset('storage/' . $loja->imagem_perfil) }}"
                                 alt="Imagem da Loja"
                                 class="img-thumbnail"
                                 width="60">
                        @else
                            <div class="bg-secondary d-flex align-items-center justify-content-center"
                                 style="width: 60px; height: 60px;">
                                <i class="fas fa-store text-light"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $loja->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-nowrap">
                        <!-- Ver Button -->
                        <a href="{{ route('lojas.show', $loja->id_loja) }}"
                           class="btn btn-sm btn-primary"
                           title="Ver detalhes">
                            <i class="fas fa-eye"></i>
                        </a>

                        <!-- Editar Button -->
                        <a href="{{ route('lojas.edit', $loja->id_loja) }}"
                           class="btn btn-sm btn-warning"
                           title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>

                        <!-- Apagar Button -->
                        <form method="POST"
                              action="{{ route('lojas.destroy', $loja->id_loja) }}"
                              class="d-inline"
                              onsubmit="return confirm('Tem certeza que deseja excluir esta loja?')">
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
            Mostrando {{ $lojas->firstItem() }} a {{ $lojas->lastItem() }} de {{ $lojas->total() }} registros
        </div>
        <div>
            {{ $lojas->appends(['search' => $search])->links() }}
        </div>
    </div>
</div>
@endsection
