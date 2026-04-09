# Lista de Melhorias Aplicadas

### 1. Sistema de Logs de Interação
- **Descrição**: Todas as interações com a API local (/api/index.php, /api/film.php, /api/logs.php) são registradas em uma tabela de logs (logs) no banco de dados.

- **Benefício**: Permite monitorar o uso da API diretamente por uma página dedicada à visuzaliação, além de facilitar a depuração em caso de erros.

### 2. Funcionalidade de Favoritos
- **Descrição**: Adicionei uma funcionalidade que permite ao usuário salvar seus filmes favoritos.

- **Como funciona**: Os IDs dos filmes favoritos são salvos no localStorage do navegador. Uma página (favorites.html) tem como o objetivo exibir o catálogo dos filmes salvos, buscando os dados completos da API local.

### 3. Arquitetura Orientada a Objetos (POO) e MVC
- **Descrição**: O projeto foi totalmente estruturado seguindo o padrão de projeto MVC, com a separação clara entre Model, View e Controller.

- **Benefício**: A arquitetura torna o código mais organizado, modular e fácil de manter e escalar no futuro.

---
