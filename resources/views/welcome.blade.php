<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comparação de Preços</title>
    <style>
        /* Estilos Globais */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: background-color 0.3s, color 0.3s;
        }

        /* Modo Claro (Light Mode) */
        body {
            background-color: #f9fafb;
            color: #4a5568;
        }

        header {
            background: linear-gradient(90deg, #2b6cb0, #3182ce);
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Modo Escuro (Dark Mode) */
        body.dark {
            background-color: #1a202c;
            color: #edf2f7;
        }

        header.dark {
            background: linear-gradient(90deg, #2d3748, #4a5568);
        }

        header .search-container {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        header input {
            padding: 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid #ccc;
            width: 250px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        header button {
            padding: 0.75rem;
            border-radius: 0.5rem;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        header button:hover {
            opacity: 0.8;
        }

        header .dark-mode {
            background-color: #2d3748;
            color: white;
        }

        /* Layout Principal */
        main {
            display: flex;
            flex-grow: 1;
            padding: 2rem;
            gap: 2rem;
            justify-content: space-between;
        }

        /* Sidebar (Categorias) */
        aside {
            width: 300px;
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 2rem;
            transition: background-color 0.3s;
            height: calc(100vh - 4rem); /* Manter o tamanho fixo mesmo com rolagem */
        }

        aside.dark {
            background-color: #2d3748;
        }

        aside h2 {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
        }

        aside button {
            width: 100%;
            text-align: left;
            background-color: transparent;
            font-weight: bold;
            cursor: pointer;
            padding: 0.75rem 0;
            border: 1px solid transparent;
            border-radius: 0.25rem;
            transition: background-color 0.3s;
        }

        aside button:hover {
            background-color: #edf2f7;
        }

        aside button.dark:hover {
            background-color: #4a5568;
        }

        aside input {
            margin-right: 0.5rem;
        }

        aside ul {
            list-style: none;
            margin-left: 1rem;
        }

        aside ul.submenu {
            display: none;
            padding-left: 1rem;
        }

        aside input[type="checkbox"]:checked ~ ul.submenu {
            display: block;
        }

        /* Produto */
        section {
            flex-grow: 1;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background-color: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease, transform 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 400px; /* Tamanho fixo para os cartões */
        }

        .product-card.dark {
            background-color: #2d3748;
            color: #edf2f7;
        }

        .product-card:hover {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            transform: translateY(-5px);
        }

        .product-card img {
            width: 100%;
            height: 200px; /* Definindo altura fixa para a imagem */
            border-radius: 0.5rem;
            object-fit: cover;
        }

        .product-card h3 {
            font-size: 1.125rem;
            font-weight: bold;
            margin-top: 1rem;
        }

        .product-card p {
            color: #718096;
            margin-top: 0.5rem;
        }

        .product-card button {
            background-color: #3182ce;
            color: white;
            width: 100%;
            padding: 0.75rem;
            border-radius: 0.5rem;
            border: none;
            margin-top: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .product-card button.dark {
            background-color: #63b3ed;
        }

        .product-card button:hover {
            background-color: #2b6cb0;
        }

        .product-card button.dark:hover {
            background-color: #3182ce;
        }

        footer {
            background-color: #2d3748;
            color: white;
            text-align: center;
            padding: 1.5rem;
        }

        footer p {
            font-size: 0.875rem;
        }

        /* Responsividade */
        @media (max-width: 1024px) {
            main {
                flex-direction: column;
                padding: 1rem;
            }

            aside {
                width: 100%;
                margin-bottom: 2rem;
                position: relative;
                box-shadow: none;
            }

            section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            header .search-container {
                flex-direction: column;
                gap: 0.5rem;
            }

            header input {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Comparador de Preços</h1>
        <div class="search-container">
            <input type="text" placeholder="Buscar produtos...">
            <button>Pesquisar</button>
            <button class="dark-mode" onclick="document.body.classList.toggle('dark'); document.querySelector('header').classList.toggle('dark'); document.querySelector('aside').classList.toggle('dark');">🌙</button>
        </div>
    </header>

    <main>
        <aside>
            <h2>Categorias</h2>
            <ul>
                <li>
                    <button>Eletrônicos ▾</button>
                    <ul class="submenu">
                        <li><input type="checkbox"> Celulares</li>
                        <li><input type="checkbox"> Notebooks</li>
                    </ul>
                </li>
                <li>
                    <button>Casa e Jardim ▾</button>
                    <ul class="submenu">
                        <li><input type="checkbox"> Móveis</li>
                        <li><input type="checkbox"> Eletrodomésticos</li>
                    </ul>
                </li>
                <li>
                    <button>Moda ▾</button>
                    <ul class="submenu">
                        <li><input type="checkbox"> Masculina</li>
                        <li><input type="checkbox"> Feminina</li>
                    </ul>
                </li>
            </ul>
        </aside>

        <section>
            <div class="product-card">
                <img src="https://via.placeholder.com/250" alt="Produto 1">
                <h3>Produto 1</h3>
                <p>R$ 199,99</p>
                <button>Ver oferta</button>
            </div>
            <div class="product-card">
                <img src="https://via.placeholder.com/250" alt="Produto 2">
                <h3>Produto 2</h3>
                <p>R$ 299,99</p>
                <button>Ver oferta</button>
            </div>
            <div class="product-card">
                <img src="https://via.placeholder.com/250" alt="Produto 3">
                <h3>Produto 3</h3>
                <p>R$ 99,99</p>
                <button>Ver oferta</button>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Comparador de Preços - Todos os direitos reservados.</p>
    </footer>

</body>
</html>
