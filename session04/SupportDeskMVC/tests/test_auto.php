<?php
// Tests automatisés SupportDesk - exécution : php tests/test_auto.php
// Prérequis : base importée (sql/base.sql) et serveur PHP lancé : php -S localhost:8080
require_once __DIR__ . '/../Controleur/Controleur.php';

$ok = 0; $ko = 0;
function check($nom, $cond) {
    global $ok, $ko;
    if ($cond) { $ok++; echo "[PASS] $nom\n"; } else { $ko++; echo "[FAIL] $nom\n"; }
}
$c = new Controleur();
$pdo = new PDO('mysql:host=localhost;dbname=supportdesk;charset=utf8mb4', 'root', '');

echo "=== Tests unitaires (Controleur/Modele) ===\n";
// T1 : affichage filtré
$alice = $c->selectAll_incidents(1);
$karim = $c->selectAll_incidents(2);
$admin = $c->selectAll_incidents(3);
check('T1 Alice voit 2 incidents', count($alice) === 2);
check('T2 Karim voit 1 incident', count($karim) === 1);
check('T3 Admin (aucun incident) voit 0 incident', count($admin) === 0);
check('T4 Alice ne voit pas l\'incident de Karim', !in_array('Écran secondaire', array_column($alice, 'titre'), true));
check('T5 Utilisateur inexistant (999) -> 0 incident', count($c->selectAll_incidents(999)) === 0);

// T6 : insertion avec le bon utilisateur
$r = $c->insert_incident(2, ['titre'=>'Test Karim','description'=>'desc','priorite'=>'haute','categorie_id'=>1,'bloquant'=>'1']);
check('T6 Insertion valide retourne []', $r === []);
$row = $pdo->query("SELECT * FROM incident WHERE titre='Test Karim'")->fetch(PDO::FETCH_ASSOC);
check('T7 utilisateur_id enregistré = 2', $row && (int)$row['utilisateur_id'] === 2);
check('T8 bloquant = 1, statut = ouvert', $row && (int)$row['bloquant'] === 1 && $row['statut'] === 'ouvert');
check('T9 Karim voit maintenant 2 incidents', count($c->selectAll_incidents(2)) === 2);
check('T10 Alice en voit toujours 2 (pas de fuite)', count($c->selectAll_incidents(1)) === 2);

// T11-T14 : validation
$base = ['titre'=>'X','description'=>'Y','priorite'=>'basse','categorie_id'=>1];
check('T11 Titre vide refusé', $c->insert_incident(1, ['titre'=>'  '] + $base) !== []);
check('T12 Description vide refusée', $c->insert_incident(1, ['description'=>''] + $base) !== []);
check('T13 Priorité invalide refusée', $c->insert_incident(1, ['priorite'=>'urgente'] + $base) !== []);
check('T14 Catégorie 0 refusée', $c->insert_incident(1, ['categorie_id'=>0] + $base) !== []);
$n = $pdo->query("SELECT COUNT(*) FROM incident")->fetchColumn();
check('T15 Aucune ligne insérée par les cas invalides (total=4)', (int)$n === 4);

// T16 : utilisateur inexistant -> contrainte FK (exception PDO attendue)
try { $c->insert_incident(999, $base); $fk = false; } catch (PDOException $e) { $fk = true; }
check('T16 Insertion avec utilisateur inexistant rejetée par la FK', $fk);

// T17 : injection SQL
$inj = $c->insert_incident(1, ['titre'=>"x'); DROP TABLE incident;--",'description'=>'d','priorite'=>'basse','categorie_id'=>1]);
$exists = $pdo->query("SHOW TABLES LIKE 'incident'")->rowCount();
check('T17 Injection SQL neutralisée (table incident intacte)', $exists === 1 && $inj === []);
// T18 : id utilisateur de type chaîne piégée
check('T18 Id "1 OR 1=1" casté -> seulement incidents de l\'utilisateur 1', count($c->selectAll_incidents('1 OR 1=1')) === count($c->selectAll_incidents(1)));

echo "\n=== Tests HTTP (parcours complet) ===\n";
$base = 'http://localhost:8080/';
function http($url, $post = null, $jar = '/tmp/jar') {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_COOKIEJAR=>$jar, CURLOPT_COOKIEFILE=>$jar, CURLOPT_FOLLOWLOCATION=>false, CURLOPT_HEADER=>true]);
    if ($post !== null) { curl_setopt($ch, CURLOPT_POST, true); curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post)); }
    $res = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    return [$code, $res];
}
@unlink('/tmp/jarA'); @unlink('/tmp/jarK');
[$code,] = http($base.'Index.php', null, '/tmp/jarA');
check('H1 Index.php sans session -> redirection 302', $code === 302);
[$code,] = http($base.'Connexion.php', ['email'=>'alice@example.com','mot_de_passe'=>'faux'], '/tmp/jarA');
check('H2 Mauvais mot de passe -> pas de redirection (200)', $code === 200);
[$code,] = http($base.'Connexion.php', ['email'=>'alice@example.com','mot_de_passe'=>'Demo123!'], '/tmp/jarA');
check('H3 Connexion Alice -> 302', $code === 302);
[$code,] = http($base.'Connexion.php', ['email'=>'karim@example.com','mot_de_passe'=>'Demo123!'], '/tmp/jarK');
check('H4 Connexion Karim -> 302', $code === 302);
[, $pageA] = http($base.'Index.php', null, '/tmp/jarA');
[, $pageK] = http($base.'Index.php', null, '/tmp/jarK');
check('H5 Alice voit "Wi-Fi impossible"', strpos($pageA, 'Wi-Fi impossible') !== false);
check('H6 Alice ne voit PAS "Écran secondaire" (Karim)', strpos($pageA, 'cran secondaire') === false);
check('H7 Karim voit "Écran secondaire"', strpos($pageK, 'cran secondaire') !== false);
check('H8 Karim ne voit PAS "Wi-Fi impossible" (Alice)', strpos($pageK, 'Wi-Fi impossible') === false);

[$code,] = http($base.'Index.php', ['titre'=>'Incident HTTP Alice','description'=>'via formulaire','priorite'=>'normale','categorie_id'=>2,'Valider'=>'1'], '/tmp/jarA');
check('H9 Création par Alice -> 302 (PRG)', $code === 302);
$uid = $pdo->query("SELECT utilisateur_id FROM incident WHERE titre='Incident HTTP Alice'")->fetchColumn();
check('H10 Incident créé rattaché à Alice (id=1)', (int)$uid === 1);
[, $pageK] = http($base.'Index.php', null, '/tmp/jarK');
check('H11 Karim ne voit pas l\'incident d\'Alice', strpos($pageK, 'Incident HTTP Alice') === false);

// Tentative de forcer un autre utilisateur via POST
http($base.'Index.php', ['titre'=>'Usurpation','description'=>'d','priorite'=>'basse','categorie_id'=>1,'utilisateur_id'=>2,'Valider'=>'1'], '/tmp/jarA');
$uid = $pdo->query("SELECT utilisateur_id FROM incident WHERE titre='Usurpation'")->fetchColumn();
check('H12 Champ POST utilisateur_id=2 ignoré : incident reste à Alice', (int)$uid === 1);

[$code,] = http($base.'Deconnexion.php', null, '/tmp/jarA');
[$code,] = http($base.'Index.php', null, '/tmp/jarA');
check('H13 Après déconnexion, Index.php -> 302', $code === 302);

echo "\nRésultat : $ok réussis, $ko échoués\n";
exit($ko ? 1 : 0);
