# 06 — Reactjs (typescript)

CONSIGNES 1

->Créer un nouveau projet (test-formulaire-intelligent) sur Gitlab et le cloner
->Lancer la commande vite pour initialiser le projet reactjs typescript
->Installer les dépendances de ton projet reactjs
->Restructurer le projet de manière a avoir dans la racine de ton src/ les répertoires suivants :

	-ui
	-composants
	-styles
	-scripts

->Dans le répertoire 'ui' mettre l'interface user du projet.
->Dans le répertoire 'composants' mettre les composants réutilisable du répertoire ui en respectant l'atomic design.
->Dans le répertoire 'style' mettre le/les feuilles de styles
->Dans le répertoire 'scripts' mettre le/les sripts si utilisé

CONSIGNES 2

Le projet consiste en la mise en place d'un formulaire avec validation temps réel

1. Ton formulaire comportera les champs : "Nom", "prénom", "email", "téléphone", "mot de passe", "confirmation mot de passe" 
2. Tu mettras en place un contrôle qui permettra d'afficher le champ suivant quand la bonne valeur est renseigné dans le champ précédant.
3. Les message d'alerte en cas d'erreur lors de la saisie seront affichés en dessous de chaque champ avec le bon background.
4. Lorsque la bonne valeur est renseigné dans un champ, afficher une alerte avec un background vert en dessous du champ
5. Le bouton valider s'affichera uniquement lorsque tous les champs sont renseigné et que les règles de validation sont passées.
6. Le click sur le bouton "valider" affichera un message de succès avec un set Timeout à 10s et stipulant que "les informations ont été envoyé avec succès"


REGLES DE VALIDATION DU FORMULAIRE : 

-Chaque champ du formulaire doit comporter au moins 06 caractères, sauf les champs de mot de passe et confirmation de mot de passe qui comporteront 12caractère au minimum
-Utiliser les expressions régulière pour valider l'adresse email
-Empecher l'affichage du champ de confirmation de mot de passe tant que la valeur saisie dans le champ "mot de passe" n'est valide et ne comporte pas au moins : une chaine de caractère en majuscule, au moins une en miniscule, au moins un caractère spécial, au moins un chiffre et 12 caractères au total.
