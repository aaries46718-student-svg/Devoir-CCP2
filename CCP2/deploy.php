<?php
// deploy.php - version adaptée à une copie locale (dossier "Devoir 2")

$deployFolder = "CCP2/Devoir 2";

echo "=== Début du déploiement (dossier local: $deployFolder) ===\n";

/** Vérifie que le dossier existe */
if (!is_dir($deployFolder)) {
    die("Erreur : dossier '$deployFolder' introuvable. Placez ce script au même niveau que le dossier 'Devoir 2'.\n");
}

/** ------------------------------------------------------
 * 2. INSTALLATION DES DÉPENDANCES COMPOSER
 * ------------------------------------------------------ */

echo "=== Étape : Installation des dépendances Composer ===\n";
if (file_exists("$deployFolder/composer.json")) {
    exec("cd \"$deployFolder\" && composer install --no-dev", $output, $result);
    if ($result !== 0) {
        echo "Attention : Composer n'a pas pu installer les dépendances (code $result).\n";
    } else {
        echo "Dépendances installées.\n";
    }
} else {
    echo "Aucun composer.json trouvé. Étape ignorée.\n";
}

/** ------------------------------------------------------
 * 3. GÉNÉRATION DU FICHIER .env
 * ------------------------------------------------------ */

echo "=== Étape : Configuration des variables d'environnement ===\n";
$db_host = readline("Entrez l'hôte de la base MySQL (ex: localhost) : ");
$db_user = readline("Entrez l'utilisateur MySQL : ");
$db_pass = readline("Entrez le mot de passe MySQL : ");
$db_name = readline("Entrez le nom de la base : ");

$envContent = "DB_HOST=$db_host\nDB_USER=$db_user\nDB_PASS=$db_pass\nDB_NAME=$db_name\n";
file_put_contents("$deployFolder/.env", $envContent);

if (strtolower(PHP_OS_FAMILY) !== 'windows') {
    @chmod("$deployFolder/.env", 0600);
}
echo "Fichier .env créé.\n";

/** ------------------------------------------------------
 * 4. INITIALISATION DE LA BASE DE DONNÉES
 * ------------------------------------------------------ */

$sqlFileCandidates = [
    "$deployFolder/DB_init.sql",
    "$deployFolder/database/DB_init.sql",
    "$deployFolder/Devoir 2/database/DB_init.sql"
];

$sqlFile = null;
foreach ($sqlFileCandidates as $c) {
    if (file_exists($c)) { $sqlFile = $c; break; }
}

if ($sqlFile) {
    echo "Import SQL depuis : $sqlFile\n";
    // Attention aux mots de passe contenant des caractères spéciaux sous Windows/CLI
    $cmd = "mysql -h " . escapeshellarg($db_host) . " -u " . escapeshellarg($db_user) . " -p" . $db_pass . " < " . escapeshellarg($sqlFile);
    exec($cmd, $output, $result);
    if ($result !== 0) {
        echo "Erreur lors de l'import de la base (code $result). Vérifie la commande mysql et les identifiants.\n";
    } else {
        echo "Base importée avec succès.\n";
    }
} else {
    echo "Aucun fichier DB_init.sql trouvé dans les emplacements testés.\n";
}

/** ------------------------------------------------------
 * 5. RÉGLAGES DE SÉCURITÉ SIMPLIFIÉS
 * ------------------------------------------------------ */

echo "=== Étape : Réglages de sécurité ===\n";
if (strtolower(PHP_OS_FAMILY) !== 'windows') {
    exec("chmod -R 0750 " . escapeshellarg($deployFolder));
} else {
    echo "(Windows détecté : saut de chmod)\n";
}

/* Sécurité */
$dangerousFiles = ["README.md", ".gitignore"];
foreach ($dangerousFiles as $file) {
    $path = "$deployFolder/$file";
    if (file_exists($path)) {
        @unlink($path);
        echo "Supprimé : $path\n";
    }
}

echo "\nDéploiement terminé.\n";
