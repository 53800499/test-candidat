# 04 — SQL

Schéma e‑commerce simplifié (PostgreSQL/MySQL).

```sql
CREATE TABLE users (
  id SERIAL PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  created_at TIMESTAMP NOT NULL
);

CREATE TABLE products (
  id SERIAL PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  price NUMERIC(10,2) NOT NULL
);

CREATE TABLE orders (
  id SERIAL PRIMARY KEY,
  user_id INT NOT NULL REFERENCES users(id),
  created_at TIMESTAMP NOT NULL
);

CREATE TABLE order_items (
  order_id INT NOT NULL REFERENCES orders(id),
  product_id INT NOT NULL REFERENCES products(id),
  qty INT NOT NULL,
  PRIMARY KEY (order_id, product_id)
);
```

## Questions
1. Les 5 produits les plus vendus (par quantité) sur les 30 derniers jours.
2. Chiffre d'affaires par jour sur les 14 derniers jours (même s'il est 0).
3. Top 5 des utilisateurs par dépenses totales, avec email et total (desc).

**Livrez** vos requêtes dans `solutions.sql`.
