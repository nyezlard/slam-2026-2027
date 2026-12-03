# SupportDesk - fin de la séance 2

Cette version ajoute l'authentification et les sessions au projet.

## Installation

1. Copier le dossier dans le répertoire du serveur web local.
2. Importer `sql/base.sql` dans MySQL/MariaDB.
3. Vérifier les identifiants PDO dans `Modele/Modele.php`.
4. Ouvrir `Connexion.php` dans le navigateur.

## Compte de démonstration

- Email : `alice@example.com`
- Mot de passe : `Demo123!`

## Fonctionnalités disponibles

- connexion avec mot de passe haché ;
- session utilisateur ;
- accès à `Index.php` uniquement après authentification ;
- création d'un incident au nom de l'utilisateur connecté ;
- affichage de ses propres incidents ;
- déconnexion complète ;
- catégories et incident bloquant


## Séance 2 - filtrage par utilisateur

- `Modele::selectAll_incidents($utilisateurId)` : `WHERE i.utilisateur_id = :utilisateur_id`
- `Modele::insert_incident($utilisateurId, $tab)` : insère `utilisateur_id`
- `Controleur` et `Index.php` transmettent l'id de l'utilisateur issu de la **session** (jamais du formulaire)
- Tests : voir `tests/RAPPORT_TESTS.md`
