# PNSL: Paróquia de Nossa Senhora de Lourdes

Site da Paróquia de Nossa Senhora de Lourdes (Arquidiocese de Natal), feito em WordPress com um tema próprio em `wp-content/themes/main`.

## Como rodar

É necessário ter o [Docker](https://docs.docker.com/get-started/get-docker/) instalado.

```shell
docker compose up -d --build
```

Na primeira execução, o banco de dados é criado a partir de `data.sql`.

* Site: <http://localhost:8008>
* phpMyAdmin: <http://localhost:8080>

As páginas "Atualizações" (`/atualizacoes`), "Mídia" (`/midia`), "Eventos" (`/eventos`) e "Contato" (`/contato`) usam os modelos de mesmo nome do tema. Se ainda não existirem no banco, crie-as no painel do WordPress.

## Estilos

Depois de alterar os estilos ou as classes do Tailwind, gere o CSS novamente:

```shell
cd wp-content/themes/main
npm install
npx tailwindcss -i src/input.css -o src/output.css
npx sass style.scss style.css
```

## Tecnologias

* [WordPress](https://br.wordpress.org/)
* [Advanced Custom Fields](https://www.advancedcustomfields.com/)
* [Tailwind CSS](https://v3.tailwindcss.com/) e [Sass](https://sass-lang.com/)
* [MariaDB](https://mariadb.org/) e [phpMyAdmin](https://www.phpmyadmin.net/)

## Autores

* **Filipe Ataíde** - [OliAtaide](https://github.com/OlIAtaide)
