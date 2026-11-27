<?php

class Modele {
    private $pdo;

    public function __construct() {
        $this->pdo = null;

        try {
            $this->pdo = new PDO("mysql:host=localhost;dbname=supportdesk;charset=utf8mb4", "root", "");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public function selectAll_incidents() {
        $sql = "SELECT i.id, i.titre, i.priorite, i.statut, c.libelle AS categorie
                FROM incident i
                INNER JOIN categorie c ON c.id = i.categorie_id
                ORDER BY i.date_creation DESC";

        $requete = $this->pdo->prepare($sql);
        $requete->execute();

        return $requete->fetchAll();
    }

    public function selectAll_categories() {
        $sql = "SELECT * FROM categorie";

        $requete = $this->pdo->prepare($sql);
        $requete->execute();

        return $requete->fetchAll();
    }
}
?>