<?php
/**
 * Script de déploiement simple pour une application PHP
 * ------------------------------------------------------
 * Ce script réalise les actions suivantes :
 * 1. Cloner un dépôt Git.
 * 2. Installer les dépendances via Composer (si présent).
 * 3. Configurer les variables d'environnement (.env).
 * 4. Initialiser la base de données avec un fichier SQL.
 * 5. Appliquer des réglages de sécurité simples.
 */

/** ------------------------------------------------------
 * 1. CLONAGE DU RÉPOTOIRE GIT
 * ------------------------------------------------------ */

$repoUrl = "https://github.com/aaries46718-student-svg/Devoir-CCP2.git";
$deployFolder = "Devoir 2";

echo "=== Étape 1 : Clonage du dépôt Git ===\n";

if (!is_dir($deployFolder)) {
    /** exec() permet d'exécuter une commande système */
    exec("git clone $repoUrl $deployFolder", $output, $result);

    if ($result !== 0) {
        die("Erreur : impossible de cloner le dépôt Git.\n");
    }
} else {
    echo "Le dossier existe déjà, pull des mises à jour...\n";
    exec("cd $deployFolder && git pull", $output, $result);
}

echo "Dépôt récupéré avec succès.\n\n";

/** ------------------------------------------------------
 * 2. INSTALLATION DES DÉPENDANCES COMPOSER
 * ------------------------------------------------------ */

echo "=== Étape 2 : Installation des dépendances Composer ===\n";

if (file_exists("$deployFolder/composer.json")) {
    exec("cd $deployFolder && composer install --no-dev", $output, $result);

    if ($result !== 0) {
        echo "Attention : Composer n'a pas pu installer les dépendances.\n";
    } else {
        echo "Dépendances installées.\n";
    }
} else {
    echo "Aucun composer.json trouvé. Étape ignorée.\n";
}

echo "\n";

/** ------------------------------------------------------
 * 3. GÉNÉRATION DU FICHIER .env
 * ------------------------------------------------------ */

echo "=== Étape 3 : Configuration des variables d'environnement ===\n";

/**
 * Le fichier .env contient les informations sensibles.
 * On demande à l'utilisateur de les entrer pour éviter de les stocker en clair dans le script.
 */

$db_host = readline("Entrez l'hôte de la base MySQL (ex: localhost) : ");
$db_user = readline("Entrez l'utilisateur MySQL : ");
$db_pass = readline("Entrez le mot de passe MySQL : ");
$db_name = readline("Entrez le nom de la base : ");

$envContent = "
DB_HOST=$db_host
DB_USER=$db_user
DB_PASS=$db_pass
DB_NAME=$db_name
";

file_put_contents("$deployFolder/.env", $envContent);

/** Permissions recommandées par l’ANSSI : fichier lisible uniquement par l’utilisateur */
chmod("$deployFolder/.env", 0600);

echo "Fichier .env généré et sécurisé.\n\n";

/** ------------------------------------------------------
 * 4. INITIALISATION DE LA BASE DE DONNÉES
 * ------------------------------------------------------ */

echo "=== Étape 4 : Initialisation de la base de données ===\n";

$sqlFile = "$deployFolder/database/DB_init.sql";

/** Vérifie si le fichier SQL existe */
if (file_exists($sqlFile)) {
    /** Commande MySQL simplifiée */
    $cmd = "mysql -h $db_host -u $db_user -p$db_pass < $sqlFile";

    exec($cmd, $output, $result);

    if ($result !== 0) {
        echo "Erreur lors de l'import de la base.\n";
    } else {
        echo "Base de données créée avec succès.\n";
    }
} else {
    echo "Aucun fichier SQL trouvé, base non initialisée.\n";
}

echo "\n";

/** ------------------------------------------------------
 * 5. RÉGLAGES DE SÉCURITÉ SIMPLIFIÉS
 * ------------------------------------------------------ */

echo "=== Étape 5 : Application de règles de sécurité ===\n";

/** Empêche l'accès direct aux dossiers sensibles */
exec("chmod -R 0750 $deployFolder");

/** Supprime les fichiers potentiellement dangereux */
$dangerousFiles = ["README.md", ".gitignore"];

foreach ($dangerousFiles as $file) {
    $path = "$deployFolder/$file";
    if (file_exists($path)) {
        unlink($path);
    }
}

echo "Permissions sécurisées et fichiers sensibles nettoyés.\n";

/** ------------------------------------------------------
 * FIN
 * ------------------------------------------------------ */

echo "\nDéploiement terminé avec succès !\n";