@extends('layouts.layout_loja')

@section('content')
@if(session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8 mx-auto" style="width: 100%;">
                <div class="form-section p-4 mb-4">
                    <!-- Formulário de Cadastro -->
                    <form id="productForm" action="{{ route('loja.criar.produto') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Seção de Importação Excel -->
                        <div class="mb-4">
                            <h5><i class="fas fa-file-excel me-2"></i>Importar Planilha</h5>
                            <div class="input-group">
                                <input type="file" name="excel_file" class="form-control" accept=".xlsx, .xls">
                                <button class="btn btn-success" type="submit" name="import" value="excel">
                                    <i class="fas fa-upload me-2"></i>Importar
                                </button>
                            </div>
                            <small class="text-muted">Formatos suportados: .xlsx, .xls (até 5MB)</small>
                        </div>

                        <!-- Campos do Produto -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nome do Produto <span class="text-danger">*</span></label>
                                <input type="text" name="nome" class="form-control" required>
                            </div>
                            <div class="col-md-6">
    <label class="form-label">Disponível <span class="text-danger">*</span></label>
    <!-- Campo oculto para garantir que 'false' seja enviado se o checkbox não for marcado -->
    <input type="hidden" name="disponibilidade" value="0">
    <input type="checkbox" name="disponibilidade" value="1" class="form-check-input">
</div>

                            <!-- Categoria como campo de texto -->
                            <div class="col-md-6">
                                <label class="form-label">Categoria <span class="text-danger">*</span></label>
                                <input type="text" name="categoria" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Preço <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">kz</span>
                                    <input type="number" name="preco" step="0.01" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Estoque <span class="text-danger">*</span></label>
                                <input type="number" name="quantidade_estoque" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                            <label class="form-label">Descrição <span class="text-danger">*</span></label>
                            <textarea name="descricao" class="form-control" rows="4" required></textarea>
                            </div>

                            <div class="col-12" style="overflow: auto; width: 400px;">
                                <label class="form-label">Imagens do Produto</label>
                                <div class="image-preview p-3 text-center">
                                    <input type="file" id="imageUpload" name="imagem[]" multiple accept="image/*" hidden>
                                    <label for="imageUpload" class="upload-label">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted"></i>
                                        <p class="mb-0">Arraste imagens ou clique para selecionar</p>
                                    </label>
                                    <div id="previewContainer" class="d-flex flex-wrap mt-3"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="d-flex justify-content-end gap-2 mt-4" style="position: absolute; top: 0; right: 4%;">
                            <!-- Botão Limpar -->
                            <button type="reset" class="btn btn-secondary" onclick="limparFormulario()">
                                <i class="fas fa-eraser me-2"></i>Limpar
                            </button>
                            <!-- Botão Salvar -->
                            <button type="submit" class="btn btn-primary" name="save" value="product">
                                <i class="fas fa-save me-2"></i>Salvar Produto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Importando o JavaScript do FilePond -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Função de Limpar Formulário
        function limparFormulario() {
            document.getElementById('productForm').reset(); // Limpar todos os campos do formulário
            // Limpar o preview de imagens
            document.getElementById('previewContainer').innerHTML = '';
        }

        // Preview de imagens
        document.getElementById('imageUpload').addEventListener('change', function(e) {
            const previewContainer = document.getElementById('previewContainer');
            previewContainer.innerHTML = '';

            for(const file of e.target.files) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'image-preview-item';
                    img.style.width = '100px';  // Adicionando limite de largura para o preview
                    img.style.marginRight = '10px'; // Separando as imagens no preview
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
