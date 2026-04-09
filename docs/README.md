# Documentação do Projeto Star Wars API

Para uma melhor visualização, pressione: `CTRL + SHIFT + V`



## - 1. Requisitos
> Para rodar este projeto, você precisará ter o XAMPP instalado em sua máquina. O XAMPP é um ambiente de desenvolvimento local que inclui o servidor Apache, o banco de dados MySQL e o interpretador PHP.

### - Baixar o XAMPP:

Para Windows: [Download do XAMPP para Windows](https://www.apachefriends.org/download.html)

Para Linux: [Download do XAMPP para Linux](https://www.apachefriends.org/download.html)


---


## - 2. Configuração Inicial

> Mover os arquivos do projeto
> O XAMPP serve as aplicações web a partir da pasta htdocs. Você precisa mover toda a pasta do seu projeto (L5/) para este diretório.

Caminho padrão do htdocs:

*Windows: C:\xampp\htdocs*

*Linux: /opt/lampp/htdocs/*


### Iniciar o XAMPP

- Abra o Painel de Controle do XAMPP e clique em "**START**" ao lado de *Apache* e *MySQL*. Eles devem ficar com o status verde ou mostrar como `running` como msotra a imagem abaixo

![img](/public/assets/img/xampp.png)

## - 3. Configuração do Banco de Dados

Após dar start no XAMPP, acesse o phpMyAdmin pelo seu navegador: acesse a URL http://localhost/phpmyadmin.

- Criar o banco de dados e as tabelas
Na interface do phpMyAdmin, clique em "Novo" para criar um novo banco de dados.
Clique na aba 'SQL' e execute o código que está [banco de dados](starwars_db%20.sql)

Copie e cole o código SQL que no arquivo [banco de dados](starwars_db%20.sql) e, logo abaixo, clique em "Executar".

![img](/public/assets/img/bancodedados.png)



## - 4. Acesse a Aplicação
Após seguir todas as etapas, acesse a URL no seu navegador para rodar a aplicação:

Catálogo de Filmes:

**OBSERVAÇÃO:** Quando for acessar qualquer filme, peço que aguarde um momento até os detalhes do filmes sejam carregados. Outro detalhe, os filmes favoritos levam um certo tempo para serem renderizados, apenas aguarde um momento que eles serão carregados e mostrados na página.

Aproveite e espero que goste!

http://localhost/L5/public/index.html
