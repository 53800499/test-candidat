# 05 — Blade (Laravel)

Dans un projet Laravel 10+ :
1. Créez un layout `resources/views/layouts/app.blade.php` avec `<header>`, `<main>`, `<footer>` et une section `@yield('content')`.
2. Créez un composant `x-product-card` (Blade) acceptant : `:title`, `:price`, `:image`.
3. Créez une page `resources/views/catalog.blade.php` qui étend le layout et affiche une grille de 6 produits via le composant.
4. Utilisez `@csrf`, `@vite` si applicable, et échappez correctement le contenu.

Bonus : Ajouter une pagination et un composant `x-badge`.
