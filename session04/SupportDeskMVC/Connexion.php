<?php

session_start();

if (isset($_SESSION['utilisateur'])) {
    header('Location: Index.php');
    exit;
}

require_once __DIR__ . '/Controleur/Controleur.php';

$controleur = new Controleur();
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $utilisateur = $controleur->authentifier(
        $_POST['email'] ?? '',
        $_POST['mot_de_passe'] ?? ''
    );

    if ($utilisateur !== false) {
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = $utilisateur;

        header('Location: Index.php');
        exit;
    }

    $erreur = 'Identifiants incorrects.';
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="css/style.css">
        <title>Connexion - SupportDesk</title>
    </head>
    <body>
        <main>
            <h1>Connexion SupportDesk</h1>

            <?php if ($erreur): ?>
                <p>
                    <?= htmlspecialchars(
                        $erreur,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>
            <?php endif; ?>

            <form method="post" action="Connexion.php">
                <p>
                    <label for="email">Email</label><br>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                    >
                </p>

                <p>
                    <label for="mot_de_passe">Mot de passe</label><br>
                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        required
                    >
                </p>

                <button type="submit">Se connecter</button>
            </form>

            <p>
                Compte de démonstration :
                alice@example.com / Demo123!
            </p>
        </main>
    </body>
</html>
