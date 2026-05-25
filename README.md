# TP E-Commerce - EHEI

## Installation

```bash
composer install
```

Configurer la base de données dans `.env` :
```
DATABASE_URL="mysql://root:@127.0.0.1:3306/e_commerce?serverVersion=8.0&charset=utf8mb4"
```

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
symfony server:start
```

## Pages

| URL                   | Description                   |
|-----------------------|-------------------------------|
| `/`                   | Liste des produits            |
| `/product/{id}`       | Détail d'un produit           |
| `/categories`         | Liste des catégories          |
| `/category/{id}`      | Produits d'une catégorie      |
| `/cart`               | Panier (session)              |
| `/cart/add/{id}`      | Ajouter au panier (POST)      |
| `/cart/remove/{id}`   | Retirer du panier             |
| `/login`              | Connexion                     |
| `/register`           | Inscription                   |
| `/logout`             | Déconnexion                   |
| `/profile`            | Profil (protégé : ROLE_USER)  |

## Architecture Cart (Etape 3)

- `CartInterface` : contrat du panier
- `SessionCart` : implémentation via session Symfony
- `ApiCart` : implémentation alternative (pour tester SOLID)
- `CartHandler` : utilise `CartInterface` via `#[Autowire]`
