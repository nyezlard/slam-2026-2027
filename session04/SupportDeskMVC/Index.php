<?php
require_once __DIR__ .'/Controleur/Controleur.php';
$controleur = new Controleur();
$lesIncidents = $controleur->selectAll_incidents();
$lesCategories = $controleur->selectAll_categories();


if (isset($_POST['Valider'])) {
    $controleur->insert_incidents($_POST);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help Desk</title>
</head>
<body>

<h2>Ajouter un incidents :)</h2>

<?php require_once __DIR__ .'/Vue/Vue_Insert_Incident.php'; ?>


<h2>Liste des incidents</h2>

<?php require_once __DIR__ .'/Vue/Vue_Selectall_Incidents.php'; ?>
    
</body>
</html>