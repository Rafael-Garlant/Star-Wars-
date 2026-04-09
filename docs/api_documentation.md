# Documentação da API Local - Projeto Star Wars
Esta documentação descreve o uso da API local construída em PHP para o projeto Star Wars. Ela é o backend que serve os dados para a aplicação frontend.

A API base para todas as requisições é http://localhost/L5/public/api.

# 1. Endpoint: Listar todos os Filmes
Este endpoint retorna uma lista completa de todos os filmes da saga Star Wars, ordenados pela data de lançamento.

- **URL**: `/index.php`

- **Método**: `GET`

- Exemplo de uso: http://localhost/L5/public/api/index.php

- **Resposta de Sucesso (Status 200 OK)**:
Retorna um objeto JSON contendo a lista de filmes.


```
json
{
  "success": true,
  "data": [
    {
      "title": "A New Hope",
      "episode_id": 4,
      "release_date": "1977-05-25",
      "characters": ["Luke Skywalker", "Darth Vader", "Leia Organa"],
      "age": {
        "years": 47,
        "months": 2,
        "days": 21
      }
    },
    // ... outros filmes ...
  ],
  "timestamp": 1678886400
}
```


--- 



# 2. Endpoint: Obter Detalhes de um Filme
> Este endpoint retorna informações detalhadas sobre um filme específico, usando seu ID como parâmetro.

- **URL**: `/film.php`

- **Método**: `GET`

- **Parâmetros**:

  - `id` (obrigatório): O ID do episódio do filme (por exemplo, `1` para "The Phantom Menace".).

- **Exemplo de uso**: http://localhost/L5/public/api/film.php?id=1.

- **Resposta de Sucesso (Status 200 OK)**: Retorna um objeto JSON com todos os detalhes do filme.

```
json
{
  "success": true,
  "data": {
    "title": "The Phantom Menace",
    "episode_id": 1,
    "director": "George Lucas",
    "producer": "Rick McCallum",
    "release_date": "1999-05-19",
    "opening_crawl": "Turmoil has engulfed the Galactic Republic...",
    "characters": ["R2-D2", "C-3PO", "Qui-Gon Jinn"],
    "age": {
      "years": 25,
      "months": 3,
      "days": 2
    }
  },
  "timestamp": 1678886400
}
```

# 3. Endpoint: Listar Logs de Interação
Este endpoint retorna a lista completa de logs de interação com a sua API, ordenados pela data/hora mais recente.

- **URL**: `/logs.php`

- **Método**: `GET`

- **Exemplo de uso**: http://localhost/L5/public/api/logs.php

- **Resposta de Sucesso (Status 200 OK)**: 
Retorna um objeto JSON contendo todas as entradas de log salvas no banco de dados.

```
json
{
  "success": true,
  "data": [
    {
      "id": "1",
      "datetime": "2025-08-15 10:30:00",
      "request": "/api/index.php"
    },
    {
      "id": "2",
      "datetime": "2025-08-15 10:30:15",
      "request": "/api/film.php?id=1"
    }
  ],
  "timestamp": 1678886400
}
```