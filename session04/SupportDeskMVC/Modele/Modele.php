<?php

class Modele
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = null;

        try {
            $this->pdo = new PDO(
                "mysql:host=localhost;dbname=supportdesk;charset=utf8mb4",
                "root",
                "",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            $this->pdo = null;
        }
    }

    public function estConnecte()
    {
        return $this->pdo !== null;
    }

    public function selectUtilisateurByEmail($email)
    {
        $sql = "SELECT
                    id,
                    nom,
                    email,
                    mot_de_passe,
                    role
                FROM utilisateur
                WHERE email = :email";

        $requete = $this->pdo->prepare($sql);
        $requete->execute([
            ':email' => $email
        ]);

        return $requete->fetch();
    }

    public function selectAll_categories()
    {
        $requete = $this->pdo->prepare(
            "SELECT id, libelle
             FROM categorie
             ORDER BY libelle"
        );

        $requete->execute();

        return $requete->fetchAll();
    }

    public function selectAll_incidents($utilisateurId)
    {
        $sql = "SELECT
                    i.id,
                    i.titre,
                    i.description,
                    i.priorite,
                    i.statut,
                    i.bloquant,
                    i.date_creation,
                    c.libelle AS categorie
                FROM incident i
                INNER JOIN categorie c
                    ON c.id = i.categorie_id
                WHERE i.utilisateur_id = :utilisateur_id
                ORDER BY i.date_creation DESC";

        $requete = $this->pdo->prepare($sql);
        $requete->execute([
            ':utilisateur_id' => (int) $utilisateurId
        ]);

        return $requete->fetchAll();
    }

    public function insert_incident($utilisateurId, $tab)
    {
        $sql = "INSERT INTO incident
                    (
                        titre,
                        description,
                        priorite,
                        statut,
                        utilisateur_id,
                        categorie_id,
                        bloquant
                    )
                VALUES
                    (
                        :titre,
                        :description,
                        :priorite,
                        'ouvert',
                        :utilisateur_id,
                        :categorie_id,
                        :bloquant
                    )";

        $requete = $this->pdo->prepare($sql);

        return $requete->execute([
            ':titre' => $tab['titre'],
            ':description' => $tab['description'],
            ':priorite' => $tab['priorite'],
            ':utilisateur_id' => (int) $utilisateurId,
            ':categorie_id' => $tab['categorie_id'],
            ':bloquant' => $tab['bloquant']
        ]);
    }
}
