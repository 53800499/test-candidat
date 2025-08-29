# 03 — PHP : Mini API JSON

Exposez `GET /api/products.php?min_price=&max_price=&q=` qui renvoie un JSON paginé.

## Données
Voir `data/products.json` (liste de produits).

## Exigences
- Réponse JSON (`Content-Type: application/json`) avec `items`, `total`, `page`, `per_page`.
- Filtrage par `min_price`, `max_price`, recherche plein texte simple sur `name` via `q`.
- Codes HTTP pertinents (`400` pour paramètres invalides).
- Sanitize/escape basique.

## Tests
- Exemple :
```bash
curl 'http://localhost:8080/exercises/03-php-api/api/products.php?q=case&min_price=10&max_price=50&page=1'
```
