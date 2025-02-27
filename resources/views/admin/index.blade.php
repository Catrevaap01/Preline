<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Visitantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card text-center">
            <div class="card-header">
                <h3>Número de Visitantes</h3>
            </div>
            <div class="card-body">
                <h1 id="visitorCount" class="display-3">Carregando...</h1>
                <button class="btn btn-primary" onclick="fetchVisitorCount()">Atualizar</button>
            </div>
        </div>
    </div>

    <script>
        // Função para buscar o número de visitantes
        async function fetchVisitorCount() {
            const response = await fetch('/get-visitor-count');
            const data = await response.json();
            document.getElementById('visitorCount').textContent = data.count;
        }

        // Chama a função ao carregar a página
        window.onload = fetchVisitorCount;
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
