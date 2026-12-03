<?php

session_start();

if (!isset($_SESSION['utilisateur'])) {
    header('Location: Connexion.php');
    exit;
}

require_once __DIR__ . '/Controleur/Controleur.php';

$controleur = new Controleur();

if (!$controleur->estConnecte()) {
    exit('Connexion impossible à la base de données.');
}

$utilisateurId = (int) $_SESSION['utilisateur']['id'];
$erreurs = [];

if (isset($_POST['Valider'])) {
    $erreurs = $controleur->insert_incident($utilisateurId, $_POST);

    if (!$erreurs) {
        header('Location: Index.php?creation=ok');
        exit;
    }
}

$lesCategories = $controleur->selectAll_categories();
$lesIncidents = $controleur->selectAll_incidents($utilisateurId);
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="css/style.css">
        <title>SupportDesk</title>
    </head>
    <body>
        <main>
            <p>
                Connecté :
                <?= htmlspecialchars(
                    $_SESSION['utilisateur']['nom'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
                |
                <a href="Deconnexion.php">Déconnexion</a>
            </p>

            <h1>SupportDesk</h1>

            <?php if (isset($_GET['creation'])): ?>
                <p>Incident créé.</p>
            <?php endif; ?>

            <?php if ($erreurs): ?>
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li>
                            <?= htmlspecialchars(
                                $erreur,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <h2>Créer un incident</h2>
            <?php include __DIR__ . '/Vue/Vue_Insert_Incident.php'; ?>

            <h2>Mes incidents</h2>
            <?php include __DIR__ . '/Vue/Vue_Selectall_Incidents.php'; ?>
        </main>
    </body>
</html>
