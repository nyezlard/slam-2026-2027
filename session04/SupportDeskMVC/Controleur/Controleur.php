<?php

require_once __DIR__ . '/../Modele/Modele.php';

class Controleur
{
    private $unModele;

    public function __construct()
    {
        $this->unModele = new Modele();
    }


    public function selectAll_incidents()
    {
        return $this->unModele->selectAll_incidents();
    }
    
    public function selectAll_categories()
    {
        return $this->unModele->selectAll_categories();
    }

    public function insert_incidents($tab)
    {
        $titre = trim($tab['titre'] ?? '');
        $description = trim($tab['description'] ??'');
        $priorite = $tab['priorite'];
        $categorie_id = (int) $tab['categorie_id'] ?? 0;

        //On créé un tableau qui va récuperer toutes les erreurs de saisie
        $erreur = [];

        //On verifie que chaque champs est bien rempli
        if ($titre === '') {
            $erreur[] = 'Veuillez remplir le titre';
        }

        if ($description === '') {
            $erreur[] = 'Veuillez remplir la déscription';
        }

        if (!in_array($priorite, ['basse','normale','haute'], true)) {
            $erreur[] = 'La priorité est invalide';
        }

        if ($categorie_id <= 0)
        {
            $erreur[] = 'La catégorie est obligatoire';
        }

        if ($erreur)
            {
                return $erreur;
            }
        
        return $this->unModele->insert_incidents(
            [
                'titre'=> $titre,
                'description'=> $description,
                'priorite'=> $priorite,
                'categorie_id'=> $categorie_id

            ]);

    }

}
