<?php
session_start();

$message = "";
$loginDisabled = false;
$remainingTime = 0;

//initialiser le compteur de tentatives si nécessaire
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = 0;
}

//vérifier si l'utilisateur est bloqué
if ($_SESSION['login_attempts'] >= 5) {
    $timeSinceLastAttempt = time() - $_SESSION['last_attempt_time'];
    
    if ($timeSinceLastAttempt < 30) {
        $loginDisabled = true;
        $remainingTime = 30 - $timeSinceLastAttempt;
        $message = "<p style='color:red;'>Trop de tentatives échouées. Veuillez attendre " . $remainingTime . " secondes.</p>";
    } else {
        //réinitialiser après 30 secondes
        $_SESSION['login_attempts'] = 0;
    }
}

if (isset($_POST['login']) && !$loginDisabled) {
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

    $users = json_decode(file_get_contents("users.json"), true);

    if (isset($users[$username]) && password_verify($password, $users[$username])) {
        //connexion réussie - réinitialiser les tentatives
        $_SESSION['login_attempts'] = 0;
        $message = "<p style='color:green;'>Vous êtes connecté</p>";
    } else {
        //echec de connexion - incrémenter les tentatives
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt_time'] = time();
        
        $remainingAttempts = 5 - $_SESSION['login_attempts'];
        
        if ($remainingAttempts > 0) {
            $message = "<p style='color:red;'>Erreur. Recommencez (" . $remainingAttempts . " tentative(s) restante(s))</p>";
        } else {
            $message = "<p style='color:red;'>Trop de tentatives échouées. Veuillez attendre 30 secondes.</p>";
            $loginDisabled = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion sécurisée</title>
    <link rel="stylesheet" href="style.css">
    <?php if ($loginDisabled && $remainingTime > 0): ?>
    <script>
        //rafraichir la page après le temps de blocage
        setTimeout(function() {
            location.reload();
        }, <?php echo $remainingTime * 1000; ?>);
    </script>
    <?php endif; ?>
</head>
<body>

<div class="container">
    <img src="logo.png" alt="Logo Sécurité" class="logo">
    <h2>Connexion</h2>

    <?php echo $message; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Identifiant" required <?php echo $loginDisabled ? 'disabled' : ''; ?>>
        <input type="password" name="password" placeholder="Mot de passe" required <?php echo $loginDisabled ? 'disabled' : ''; ?>>

        <div class="buttons">
            <button type="reset" <?php echo $loginDisabled ? 'disabled' : ''; ?>>Reset</button>
            <button type="submit" name="login" <?php echo $loginDisabled ? 'disabled' : ''; ?>>Valider</button>
            <a href="register.php" class="btn">Ajout compte</a>
        </div>
    </form>
    
    <?php if ($_SESSION['login_attempts'] > 0 && $_SESSION['login_attempts'] < 5): ?>
    <p style="font-size: 12px; color: #ff6b6b; text-align: center; margin-top: 10px;">
        Tentatives: <?php echo $_SESSION['login_attempts']; ?>/5
    </p>
    <?php endif; ?>
</div>

</body>
</html>