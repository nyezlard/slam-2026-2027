<?php
require_once __DIR__ . '/controleur/controleur.php';

$controleur = new Controleur();
$lesIncidents = $controleur->selectAll_incidents();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk</title>
</head>
<body>
    
<h2>Liste des incidents</h2>

<?php include __DIR__ . '/vue/vue_SelectAll_Incidents.php'; ?>

</body>
</html>