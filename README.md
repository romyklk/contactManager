# Évaluation PHP orienté objet : application MVC de gestion de contacts

**Durée :** 2h
**Notation :** sur 20 points


## Contexte

Vous venez d'être intégré à une petite équipe de développement. Un collègue a commencé une application web de gestion de contacts, construite selon l'architecture MVC, mais il a quitté le projet avant de l'avoir terminée.

L'application permet de consulter un carnet d'adresses. Chaque contact possède un nom, un prénom, une adresse email (unique) et, éventuellement, un numéro de téléphone.

Le projet se trouve dans le dossier `contactManager/`. Il contient déjà :

- le script SQL de création de la base de données (`database.sql`) ;
- la classe de connexion à la base (`Database`) et l'entité `Contact` ;
- le point d'entrée de l'application (`public/index.php`), qui route les requêtes vers le contrôleur ;
- un layout et ses partials (`header.php`, `footer.php`), ainsi que la feuille de style ;
- deux maquettes HTML dans le dossier `templates/`, qui montrent l'aspect attendu des pages.

Le reste du code est à écrire. Les endroits à compléter sont signalés par des commentaires `TODO`.

## Mise en route

Importez le fichier `database.sql` dans phpMyAdmin, puis vérifiez les paramètres de connexion dans `src/Models/Database.php`.
Installez l'autoloader avec la commande `composer install`

## Travail à réaliser

### Partie 1 : préparer le projet

Le projet utilise l'autoloader de Composer, qui suppose que chaque classe et chaque fonction est rangée dans un namespace. Aucun fichier du dossier `src/` n'en possède encore : ajoutez les namespaces `App\Models`, `App\Controllers` et `App\Helpers` ainsi que les instructions `use` nécessaires, `Database.php` compris.

### Partie 2 : écrire les fonctions utilitaires

Le dossier `src/Helpers/` contient trois fichiers vides. Chacun doit définir une fonction utilisée par le reste de l'application :

- `hydrate()` transforme une ligne issue de la base de données en objet ;
- `render()` affiche une vue à l'intérieur du layout, en lui transmettant des données ;
- `redirect()` redirige l'utilisateur vers une autre page.

Les signatures sont déjà écrites : respectez-les.

### Partie 3 : accéder à la base de données

Complétez la classe `ContactRepository`, qui regroupe toutes les requêtes SQL de l'application : récupérer les contacts, en récupérer un par son identifiant, en ajouter, en modifier et en supprimer. Les contacts lus en base doivent être retournés sous forme d'objets `Contact`.

### Partie 4 : construire le CRUD

Complétez le contrôleur `ContactController` pour que l'application permette de :

- **lister** tous les contacts dans un tableau ;
- **ajouter** un contact grâce à un formulaire ;
- **modifier** un contact existant grâce à un formulaire pré-rempli ;
- **supprimer** un contact depuis la liste.

Les champs nom, prénom et email sont obligatoires. Les erreurs de saisie doivent être signalées à l'utilisateur.

Créez ensuite les deux vues nécessaires dans `src/Views/contacts/` (`list.php` et `form.php`) en vous appuyant sur les maquettes du dossier `templates/`. Une vue ne contient que le contenu propre à sa page : l'en-tête et le pied de page sont ajoutés par le layout.

## Contraintes

- Les requêtes SQL doivent être préparées.
- Toute donnée affichée dans une vue doit être protégée avec `htmlspecialchars()`.
- Vous ne devez pas modifier `public/index.php`, `composer.json`, le layout, les partials ni la feuille de style.
- Votre code doit être commenté.

## Barème

| Critère                                              | Points |
| ---------------------------------------------------- | ------ |
| Namespaces et autoloader                             | 1      |
| Fonction `hydrate()`                                 | 2      |
| Fonction `render()`                                  | 2      |
| Fonction `redirect()`                                | 1      |
| Lister les contacts                                  | 3      |
| Ajouter un contact                                   | 3      |
| Modifier un contact                                  | 3      |
| Supprimer un contact                                 | 2      |
| Qualité du code (sécurité, commentaires, lisibilité) | 3      |
| **Total**                                            | **20** |


---

**NB :**

- L'essentiel n'est pas de terminer le sujet à 100 %, mais d'être capable d'expliquer et de justifier vos choix.
- Toute utilisation d'une intelligence artificielle sera pénalisée.
- Une évaluation orale, composée de 4 questions et notée sur 20, aura lieu à la fin de l'épreuve. Votre note finale sera la somme des deux évaluations (travail pratique et oral).
