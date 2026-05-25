# TP E-Commerce - Etape 1

Intégration des pages HTML dans un projet Symfony 7.3.

## Installation

```bash
composer install
symfony server:start
```

Ensuite copier les images du dossier `files/` du repo du prof dans `public/images/` :
`item.png`, `mouse.png`, `profile.png`, `airbod.png`, `thumbnail.png`.

## Mapping pages du prof → templates Symfony

| Page du prof                       | Route                     | Template Twig                       |
|------------------------------------|---------------------------|-------------------------------------|
| `files/index.html` (Accueil)       | `/`                       | `home.html.twig`                    |
| `files/product_details.html`       | `/product/{id}`           | `product_details.html.twig`         |
| `files/browse_categories.html`     | `/categories`             | `categories.html.twig`              |
| `files/products_by_category.html`  | `/category/{name}`        | `products_by_category.html.twig`    |
| `files/cart.html`                  | `/cart`                   | `cart.html.twig`                    |
| `files/login.html`                 | `/login`                  | `login.html.twig`                   |
| `files/profile.html`               | `/profile`                | `profile.html.twig`                 |

## Notes

- Pas de base de données utilisée.
- Pas de JavaScript dynamique (seulement Bootstrap JS pour la navbar).
- Toutes les templates héritent de `base.html.twig` (navbar + footer mutualisés).
- Les liens utilisent `{{ path('nom_route') }}` au lieu d'URL en dur.
