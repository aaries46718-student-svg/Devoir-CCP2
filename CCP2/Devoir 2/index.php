<?php
session_start();


$erreur = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    
    // Vérification simple des identifiants
    if ($user == 'admin' && $pass == 'admin_password123') {
        $_SESSION['user'] = 'admin';
        $_SESSION['role'] = 'admin';
        header('Location: notations.php');
        exit;
    } 
    elseif ($user == 'user' && $pass == 'user_password123') {
        $_SESSION['user'] = 'user';
        $_SESSION['role'] = 'user';
        header('Location: notations.php');
        exit;
    
    }
    elseif ($user == 'alice' && $pass == 'alice_password123') {
        $_SESSION['user'] = 'alice';
        $_SESSION['role'] = 'user';
        header('Location: notations.php');
        exit;
    }
    elseif ($user == 'bob' && $pass == 'bob_password123') {
        $_SESSION['user'] = 'bob';
        $_SESSION['role'] = 'user';
        header('Location: notations.php');
        exit;
    }
    elseif ($user == 'charlie' && $pass == 'charlie_password123') {
        $_SESSION['user'] = 'charlie';
        $_SESSION['role'] = 'user';
        header('Location: notations.php');
        exit;
    }
    elseif ($user == 'diane' && $pass == 'diane_password123') {
        $_SESSION['user'] = 'diane';
        $_SESSION['role'] = 'user';
        header('Location: notations.php');
        exit;
    }
    else {
        $erreur = 'Identifiants incorrects !';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet">
</head>
<body>
    <div class="login-box">
        <h1>Notation de Films</h1>
        
        <?php if ($erreur): ?>
            <p style="color: red;"><?= $erreur ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <div>
                <label>Nom d'utilisateur :</label>
                <input type="text" name="username" required>
            </div>
            
            <div>
                <label>Mot de passe :</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit">Se connecter</button>
        </form>
        
        <p style="margin-top: 20px; font-size: 14px;">
            <strong>Comptes de test :</strong><br>
            Admin : admin/ admin_password123<br>
            User : user/ user_password123  (exemple : alice / alice_password123)
        </p>
    </div>
</body>
</html>