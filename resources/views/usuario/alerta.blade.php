<div class="container py-3">
    <div class="row">
        @forelse($alertas as $alerta)
        <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-3">
            <div class="card h-100 shadow-sm">
                <!-- Imagem do produto com altura menor -->
                <img src="{{ asset($alerta->imagem) }}" class="card-img-top" alt="{{ $alerta->produto_nome }}" style="height: 100px; object-fit: cover;">
                <div class="card-body p-2 d-flex flex-column">
                    <!-- Nome do produto com fonte menor -->
                    <h6 class="card-title mb-1" style="font-size: 0.8rem;">{{ $alerta->produto_nome }}</h6>

                    <!-- Nome da loja -->
                    @if(isset($alerta->loja) && $alerta->loja->nome)
                        <p class="card-text text-muted mb-1" style="font-size: 0.7rem;"> {{ $alerta->loja->nome }}</p>
                    @elseif(isset($alerta->loja_nome))
                        <p class="card-text text-muted mb-1" style="font-size: 0.7rem;">{{ $alerta->loja_nome }}</p>
                    @endif

                    <!-- Preço do produto -->
                    <p class="card-text mb-1" style="font-size: 0.75rem;">{{ number_format($alerta->precos->first()->preco, 2, ',', '.') }} kz</p>

                    <!-- Botão de detalhes com padding e fonte reduzidos -->
                    <a href="{{ route('produtos.show', $alerta->id_produto) }}" class="btn btn-primary btn-sm mt-auto" style="font-size: 0.7rem; padding: 0.25rem 0.5rem;">Detalhes</a>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Nenhum produto favoritado encontrado.
                </div>
            </div>
        @endforelse
    </div>
</div>
