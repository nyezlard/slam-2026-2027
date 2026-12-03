# Rapport de test - SupportDesk (séance 2)

**Périmètre** : `selectAll_incidents($utilisateurId)` et `insert_incident($utilisateurId, $tab)` (Modele, Controleur, Index.php).
**Environnement** : PHP 8.3.6, MariaDB 10.11, serveur intégré `php -S localhost:8080`, base issue de `sql/base.sql`.

## 1. Anomalies constatées avant correction

| # | Constat (code initial) | Gravité |
|---|---|---|
| A1 | `selectAll_incidents()` renvoyait **tous** les incidents (3 pour Alice au lieu de 2) : fuite de données entre utilisateurs | Haute |
| A2 | `insert_incident()` n'envoyait pas `utilisateur_id` : `PDOException SQLSTATE[HY093] Invalid parameter number`, aucune création possible | Haute |

## 2. Corrections apportées

- Modèle : `selectAll_incidents($utilisateurId)` filtre avec `WHERE i.utilisateur_id = :utilisateur_id` (requête préparée).
- Modèle : `insert_incident($utilisateurId, $tab)` lie `:utilisateur_id`.
- Contrôleur : les deux méthodes reçoivent l'id et le castent en entier.
- `Index.php` : l'id vient de `$_SESSION['utilisateur']['id']`, jamais de `$_POST`.

## 3. Tests automatisés (IA) - `tests/test_auto.php`

Résultat : **31 réussis / 0 échoué** (journal brut : `tests/resultat_tests_auto.txt`).

| Groupe | Tests | Vérifie |
|---|---|---|
| Filtrage | T1-T5, T9-T10 | Alice 2, Karim 1, Admin 0, inconnu 0 ; pas de fuite après insertion |
| Insertion | T6-T8 | `utilisateur_id` correct, `statut=ouvert`, `bloquant=1` |
| Validation | T11-T15 | titre/description vides, priorité invalide, catégorie 0 refusés, aucune ligne parasite |
| Intégrité | T16 | utilisateur inexistant rejeté par la clé étrangère |
| Sécurité | T17-T18 | injection SQL neutralisée ; id piégé `"1 OR 1=1"` sans effet |
| HTTP | H1-H13 | redirection sans session, mauvais mot de passe, isolation Alice/Karim, création via formulaire, **usurpation par champ POST `utilisateur_id` ignorée**, déconnexion |

Lancer : importer `sql/base.sql`, `php -S localhost:8080`, puis `php tests/test_auto.php` (extension `curl` requise).

## 4. Tests manuels - à compléter dans le navigateur

Réinitialiser la base (`sql/base.sql`) avant de commencer. Mot de passe de tous les comptes : `Demo123!`.

| ID | Étapes | Résultat attendu | Résultat obtenu | OK/KO |
|---|---|---|---|---|
| M1 | Ouvrir `Index.php` sans être connecté | Redirection vers `Connexion.php` | | |
| M2 | Se connecter avec alice@example.com / mauvais mot de passe | Message « Identifiants incorrects. » | | |
| M3 | Se connecter avec alice@example.com / Demo123! | Accès à Index.php, « Connecté : Alice Martin » | | |
| M4 | Observer « Mes incidents » (Alice) | 2 incidents : Wi-Fi impossible, Erreur logiciel | | |
| M5 | Créer un incident (titre, description, priorité Haute, catégorie Réseau, bloquant coché) | Message « Incident créé. », 3 lignes, bloquant = Oui | | |
| M6 | Valider le formulaire avec la catégorie non choisie | Blocage par le navigateur (champ requis) | | |
| M7 | Actualiser (F5) après la création | Pas de doublon (redirection PRG) | | |
| M8 | Se déconnecter puis se connecter avec karim@example.com | 1 seul incident : Écran secondaire | | |
| M9 | Karim crée un incident | Visible chez Karim uniquement | | |
| M10 | Se reconnecter avec Alice | Les incidents de Karim n'apparaissent pas | | |
| M11 | Se connecter avec admin@example.com | « Vous n'avez aucun incident à afficher. » | | |
| M12 | Après déconnexion, bouton Précédent du navigateur puis Index.php | Retour vers Connexion.php | | |
| M13 | Saisir `<script>alert(1)</script>` comme titre | Affiché en texte, pas d'exécution | | |
| M14 | Vérifier dans phpMyAdmin la colonne `utilisateur_id` des nouveaux incidents | Correspond à l'utilisateur connecté | | |

## 5. Limites et pistes

- Le rôle `admin` ne voit que ses propres incidents (conforme à la consigne ; une vue globale serait une évolution).
- Les identifiants PDO (`root` sans mot de passe) sont à remplacer hors environnement local.
- Pas de jeton CSRF sur le formulaire de création (hors périmètre de la séance).
