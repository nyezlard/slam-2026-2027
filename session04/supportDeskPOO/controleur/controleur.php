<?php
require_once __DIR__ . '/../modele/modele.php';

class Controleur {
    private $unModele;

    public function __construct() {
        $this->unModele = new Modele();
    }

    public function selectAll_incidents() {
        return $this->unModele->selectAll_incidents();
    }

    public function selectAll_categories() {
        return $this->unModele->selectAll_categories();
    }
}
?>