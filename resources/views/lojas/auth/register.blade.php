<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <!-- Importando o CSS do FilePond -->
    <link href="{{asset('register/css/filepond.min.css')}}" rel="stylesheet">
    <link href="{{asset('register/css/filepond-plugin-image-preview.css')}}" rel="stylesheet">
    <link href="{{asset('register/css/styles.css')}}" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <a href="/">
            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
        </a>
        <h2>Formulário de Registro</h2>
        @if(session('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <!-- Formulário de Registro -->
        <form id="registroForm" action="{{ route('loja.perform') }}" method="POST" enctype="multipart/form-data">
            @csrf <!-- Token CSRF para proteger o formulário contra CSRF -->
            <!-- Divisão do Formulário -->
            <div class="form-container">
                <!-- Parte Esquerda: Campos do Usuário -->
                <div class="form-left">
                    <h3>Dados do Usuário</h3>
                    <div class="form-group">
                        <label for="nome">Nome:</label>
                        <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>
                    </div>
                    <div class="form-group">
                        <label for="n_bi">Nº do BI:</label>
                        <input type="text" id="n_bi" name="n_bi" placeholder="Digite o número do BI">
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" placeholder="Digite seu email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Senha:</label>
                        <input type="password" id="password" name="password" placeholder="Digite sua senha" required>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirmar Senha:</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Confirme sua senha" required>
                    </div>
                </div>

                <!-- Parte Direita: Campos da Loja -->
                <div class="form-right">
                    <h3>Dados da Loja</h3>
                    <div class="form-group">
                        <label for="nome_loja">Nome da Loja:</label>
                        <input type="text" id="nome_loja" name="nome_loja" placeholder="Digite o nome da loja" required>
                    </div>
                    <div class="form-group">
                        <label for="NIF">NIF:</label>
                        <input type="text" id="NIF" name="NIF" placeholder="Digite o NIF" required>
                    </div>
                    <div class="form-group">
                        <label for="descricao_loja">Descrição:</label>
                        <textarea id="descricao_loja" name="descricao_loja" placeholder="Descreva a loja"></textarea>
                    </div>

                    <!-- Campo de upload de imagem com FilePond -->
                    <div class="form-group">
                        <label for="imagem_perfil_loja">Imagem de Perfil da Loja:</label>
                        <input type="file" class="filepond" name="imagem_perfil_loja" id="imagem_perfil_loja" />
                    </div>
                </div>
            </div>

            <!-- Botão de Envio -->
            <div class="form-group full-width">
                <button type="submit">Registrar</button>
            </div>
        </form>
    </div>

    <!-- Importando o JavaScript do FilePond -->
    <script src="{{ asset('register/js/filepond.min.js') }}"></script>
    <script src="{{ asset('register/js/filepond-plugin-image-preview.js') }}"></script>

    <script>
        // Registra o plugin de pré-visualização de imagens
        /*document.addEventListener('DOMContentLoaded', function() {
    // Registra o plugin de pré-visualização de imagens
    FilePond.registerPlugin(FilePondPluginImagePreview);

    // Inicializando o FilePond para o campo de arquivo
    FilePond.create(document.querySelector('#imagem_perfil_loja'), {
        allowMultiple: false,  // Apenas um arquivo
        maxFileSize: '5MB',    // Tamanho máximo de 5MB
        acceptedFileTypes: ['image/*'], // Apenas imagens
        labelIdle: 'Arraste e solte a imagem aqui ou <span class="filepond--label-action">Escolha um arquivo</span>',
        labelFileProcessing: 'Carregando...',
        labelFileProcessingComplete: 'Upload Completo',
        labelFileProcessingError: 'Erro no Upload',
        labelFileRemove: 'Excluir',
        credits: false,
        imagePreviewMinHeight: 44,
        imagePreviewMaxHeight: 256,

        onaddfile: (e) => {
            console.log('Arquivo adicionado:', e.file);
        },

        onremovefile: (e) => {
            console.log('Arquivo removido:', e.file);
        }
    });
});*/


    </script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>