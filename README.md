# Test technique — Développeur Web (HTML, CSS, PHP, JavaScript, SQL, Blade, Reactjs Git)

**Durée conseillée :** 90–120 minutes  
**Consignes :**
1. Travaillez dans un dépôt Git privé. Faites **au moins 2 commits** par exercice avec des messages clairs.
2. Au terme du test, poussez votre dépôt et créez un **pull request** vers la branche `main`.
3. Envoyez le lien du PR + votre nom à l'adresse de contact.
4. Vous pouvez utiliser la documentation officielle. Évitez les générateurs IA.

---

## Lien à envoyer au candidat
Quand vous aurez déployé ce dossier sur votre hébergement (ou sur un service gratuit type Netlify/Vercel ou un mutualisé PHP), envoyez simplement :

```
https://votredomaine.tld/test-candidat/index.html?token=XXXX-YYYY
```

Remplacez `votredomaine.tld` par votre domaine et `token` par un identifiant que vous créez.

---

## Structure
- `index.html` – page d'accueil + formulaire de contact du candidat.
- `exercises/01-ui-card/` – HTML/CSS.
- `exercises/02-js-form/` – JavaScript DOM/validation.
- `exercises/03-php-api/` – mini API PHP + test.
- `exercises/04-sql/` – énoncé SQL + schéma.
- `exercises/05-blade/` – gabarits Blade (Laravel).
- `exercises/06-reactjs/` – formulaire intuitive + validation.
- `submit.php` – réception simple (CSV) si vous avez PHP.
- `rubric.md` – grille de correction.

---

## Démarrage rapide
### Option A — Sans serveur (front seulement)
Ouvrez `index.html` dans un navigateur et suivez les liens d'exercices 1 et 2.

### Option B — PHP local
```bash
php -S localhost:8080 -t .
```
Puis rendez-vous sur http://localhost:8080

### Option C — Laravel (pour Blade)
Copiez `exercises/05-blade/resources` dans un squelette Laravel 10+ et servez via `php artisan serve`.

---

## Envoi des réponses
- Front (01, 02) : mettez vos fichiers dans le dépôt Git.
- PHP/API (03) : code + `curl` de test.
- SQL (04) : `solutions.sql` avec vos requêtes.
- Blade (05) : templates et capture d'écran.
- Reactjs (06) : mettez votre travail dans un deuxième dépôt Git.

Bon courage !
