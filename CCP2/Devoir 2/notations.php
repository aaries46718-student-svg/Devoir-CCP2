<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

// Connexion
try {
    $pdo = new PDO('mysql:host=localhost;dbname=films_ratings;charset=utf8mb4', 'admin', 'admin_password123', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$message = "";

// Création
if (isset($_POST['creer'])) {
    if ($_SESSION['role'] === 'user') {
        $stmt = $pdo->prepare("SELECT id_user FROM Internautes WHERE prenom = ?");
        $stmt->execute([$_SESSION['user']]);
        $id_user = $stmt->fetchColumn();
    } else {
        $id_user = $_POST['id_user'];
    }
    try {
        $stmt = $pdo->prepare("INSERT INTO Notation (id_user, id_film, note) VALUES (?, ?, ?)");
        $stmt->execute([$id_user, $_POST['id_film'], $_POST['note']]);
        $message = "Notation créée.";
    } catch (PDOException $e) {
        $message = "Erreur : cette notation existe déjà.";
    }
}

// Modification
if (isset($_POST['modifier'])) {
    if ($_SESSION['role'] === 'user') {
        $stmt = $pdo->prepare("SELECT id_user FROM Internautes WHERE prenom = ?");
        $stmt->execute([$_SESSION['user']]);
        $user_id = $stmt->fetchColumn();
        $stmt = $pdo->prepare("SELECT id_user FROM Notation WHERE id_notation = ?");
        $stmt->execute([$_POST['id_notation']]);
        if ($user_id == $stmt->fetchColumn()) {
            $stmt = $pdo->prepare("UPDATE Notation SET note = ? WHERE id_notation = ?");
            $stmt->execute([$_POST['note'], $_POST['id_notation']]);
            $message = "Notation modifiée.";
        } else $message = "Vous ne pouvez modifier que vos notations.";
    } else {
        $stmt = $pdo->prepare("UPDATE Notation SET note = ? WHERE id_notation = ?");
        $stmt->execute([$_POST['note'], $_POST['id_notation']]);
        $message = "Notation modifiée.";
    }
}

// Suppression (admin)
if (isset($_POST['supprimer']) && $_SESSION['role'] === 'admin') {
    $stmt = $pdo->prepare("DELETE FROM Notation WHERE id_notation = ?");
    $stmt->execute([$_POST['id_notation']]);
    $message = "Notation supprimée.";
}

// Données
$films = $pdo->query("SELECT id_film, titre FROM Film ORDER BY titre")->fetchAll();
$internautes = $pdo->query("SELECT id_user, nom, prenom FROM Internautes ORDER BY nom")->fetchAll();
$current_user_id = null;
if ($_SESSION['role'] === 'user') {
    $stmt = $pdo->prepare("SELECT id_user FROM Internautes WHERE prenom = ?");
    $stmt->execute([$_SESSION['user']]);
    $current_user_id = $stmt->fetchColumn();
}

// Filtres
$sql = "SELECT n.id_notation, n.note, i.id_user, i.nom, i.prenom, f.id_film, f.titre
        FROM Notation n
        JOIN Internautes i ON n.id_user = i.id_user
        JOIN Film f ON n.id_film = f.id_film
        WHERE 1=1";
$params = [];
if (!empty($_GET['id_film'])) { $sql .= " AND n.id_film = ?"; $params[] = $_GET['id_film']; }
if (!empty($_GET['id_user'])) { $sql .= " AND n.id_user = ?"; $params[] = $_GET['id_user']; }
$stmt = $pdo->prepare($sql . " ORDER BY n.id_notation DESC");
$stmt->execute($params);
$notations = $stmt->fetchAll();

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Notations</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Notations de films</h1>
    <p>Connecté : <strong><?= $_SESSION['user'] ?></strong> (<?= htmlspecialchars($_SESSION['role']) ?>)
    <a href="?logout=1">Déconnexion</a></p>

    <?php if ($message): ?><div class="message"><?= $message ?></div><?php endif; ?>

    <!-- Création -->
    <form method="POST" class="box">
        <h2>Ajouter une notation</h2>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <select name="id_user" required>
                <option value="">-- Choisir un internaute --</option>
                <?php foreach ($internautes as $i): ?>
                    <option value="<?= $i['id_user'] ?>"><?= $i['prenom'].' '.$i['nom'] ?></option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <input type="hidden" name="id_user" value="<?= $current_user_id ?>">
            <p>Vous notez en tant que : <?= ucfirst($_SESSION['user']) ?></p>
        <?php endif; ?>
        <select name="id_film" required>
            <option value="">-- Choisir un film --</option>
            <?php foreach ($films as $f): ?>
                <option value="<?= $f['id_film'] ?>"><?= $f['titre'] ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="note" min="0" max="10" step="0.1" placeholder="Note" required>
        <button name="creer">Créer</button>
    </form>

    <!-- Filtres -->
    <form method="GET" class="box">
        <h2>Filtres</h2>
        <select name="id_film" onchange="this.form.submit()">
            <option value="">Tous les films</option>
            <?php foreach ($films as $f): ?>
                <option value="<?= $f['id_film'] ?>" <?= ($_GET['id_film'] ?? '') == $f['id_film'] ? 'selected' : '' ?>><?= $f['titre'] ?></option>
            <?php endforeach; ?>
        </select>
        <select name="id_user" onchange="this.form.submit()">
            <option value="">Tous les internautes</option>
            <?php foreach ($internautes as $i): ?>
                <option value="<?= $i['id_user'] ?>" <?= ($_GET['id_user'] ?? '') == $i['id_user'] ? 'selected' : '' ?>><?= $i['prenom'].' '.$i['nom'] ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($_GET['id_film']) || !empty($_GET['id_user'])): ?>
            <a href="notations.php">Réinitialiser</a>
        <?php endif; ?>
    </form>

    <!-- Liste -->
    <h2>Liste des notations (<?= count($notations) ?>)</h2>
    <table>
        <tr><th>ID</th><th>Internaute</th><th>Film</th><th>Note</th><th>Actions</th></tr>
        <?php foreach ($notations as $n): ?>
        <tr>
            <td><?= $n['id_notation'] ?></td>
            <td><?= $n['prenom'].' '.$n['nom'] ?></td>
            <td><?= $n['titre'] ?></td>
            <td><?= $n['note'] ?>/10</td>
            <td>
                <?php if ($_SESSION['role'] === 'admin' || $n['id_user'] == $current_user_id): ?>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="id_notation" value="<?= $n['id_notation'] ?>">
                    <input type="number" name="note" value="<?= $n['note'] ?>" min="0" max="10" step="0.1" style="width:60px">
                    <button name="modifier">Modifier</button>
                </form>
                <?php endif; ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer ?')">
                    <input type="hidden" name="id_notation" value="<?= $n['id_notation'] ?>">
                    <button name="supprimer" style="background:#dc3545;color:#fff">Supprimer</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
