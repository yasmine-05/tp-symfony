# TP 01 Symfony – Contrôleurs, Request/Response, Twig

Projet réalisé par **Yasmine El Kadouri** – EHEI Oujda.

## Lancer le projet

```bash
docker compose up -d --build
docker compose exec fpm composer install
```

Puis ouvrir https://localhost (accepter le certificat auto-signé).

## Contenu du TP

| Partie | Fichiers | URL de test |
|---|---|---|
| Premier contrôleur + Twig | `PageController`, `templates/page/index.html.twig` | `/` |
| Page produits | `ProductController`, `templates/product/list.html.twig` | `/products` |
| Objet Request (query + POST) | `ProductController` | `/products?limit=10&page=3&term=symfony` |
| DTO + `#[MapQueryString]`, `#[MapRequestPayload]`, `#[MapQueryParameter]` | `src/DTO/Search.php`, `src/DTO/Pagination.php` | `/products?term=symfony` puis rechercher « Web » |
| Objet Response | `ResponseController` | `/demo/json`, `/demo/home`, `/demo/google`, `/demo/file` |

## Stack

Symfony 8.2 · PHP 8.5 · Nginx · MySQL 8.4 · Docker