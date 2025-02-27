![Preline Logo](public/img/logos/preline_logo.svg)
# Preline

Este é um projeto acadêmico desenvolvido em grupo para comparar preços de diferentes produtos em várias lojas online. O objetivo é ajudar os usuários a encontrar os melhores preços disponíveis. **Nota:** O projeto ainda está em construção.

## Funcionalidades Planejadas

- Pesquisa de produtos em várias lojas online
- Comparação de preços dos produtos encontrados
- Histórico de preços para análise de tendências
- Alerta de preços quando um produto atinge um preço desejado
- Interface amigável e fácil de usar

## Funcionalidades Futuras

- Implementar autenticação de usuário por redes socias
- Adicionar suporte a múltiplos idiomas
- Melhorar desempenho em dispositivos móveis
- Cadastramento de produtos em massa
- Leitura de arquivos excel, pdf, etc
- API para Integração Externa

## Tecnologias Utilizadas

- Linguagem: PHP
- Framework: Laravel
- Banco de Dados: MySQL
- Web Scraping: Goutte (?)
- Controle de Versão: Git, GitHub

## Instalação

1. Clone este repositório:
    ```bash
    git clone https://github.com/Justino-code/preline.git
    ```

2. Navegue até o diretório do projeto:
    ```bash
    cd preline
    ```

3. Instale as dependências do Composer:
    ```bash
    composer install
    ```

4. Crie o arquivo `.env` e configure suas variáveis de ambiente. Você pode copiar o exemplo fornecido:
    ```bash
    cp .env.example .env
    ```

5. Gera chave de aplicativo:
    ```bash
    php artisan key:generate
    ```

7. Configure seu banco de dados no arquivo `.env`.

8. Execute as migrações do banco de dados:
    ```bash
    php artisan migrate
    ```

9. Instala as dependências do NPM
    ```bash
    npm install
    ```
10. Compile os assets
    ```bash
    npm run dev
    ```
11. Limpa as configuracoes e o cache
    ```bash
    php artisan config:clear
    php artisan config:cache
    ```
12. Inicie o servidor local:
    ```bash
    php artisan serve
    ```

## Uso

1. Abra o navegador e vá para `http://localhost:8000`.
2. Digite o nome do produto que você deseja pesquisar.
3. Veja a lista de preços de diferentes lojas.
4. Adicione produtos à sua lista de alertas de preços para receber notificações quando atingirem um preço desejado.

## Contribuição

## Autores 
- Celestial 
- Celso 
- Gabriel 
- Honorato
- Justino
- Pio
- Vadisley

## Licença

Este projeto está licenciado sob a Licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

## Contato