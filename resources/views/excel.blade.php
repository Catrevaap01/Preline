<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importar Excel</title>
</head>
<body>

    <h1>Importar Dados do Excel</h1>

    <!-- Formulário para fazer o upload do arquivo Excel -->
    <form action="{{ route('excel.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" required>
        <button type="submit">Importar</button>
    </form>

    <br>

    <!-- Exibir os dados importados -->
    @if(isset($data) && !empty($data))
        <h2>Dados Importados:</h2>
        <table border="1">
            <thead>
                <tr>
                    <!-- Exibe as chaves da primeira linha como cabeçalhos da tabela -->
                    @foreach (array_keys($data[0]) as $header)
                        <th>{{ ucfirst($header) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $row)
                    <tr>
                        @foreach ($row as $column)
                            <td>{{ $column }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Nenhum dado importado.</p>
    @endif

</body>
</html>
