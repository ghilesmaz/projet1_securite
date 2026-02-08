<?php
$message = "";

if (isset($_POST['register'])) {
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

    // validation du mot de passe
    $passwordValid = true;
    $errorMessages = [];

    // verifier la longueur (minimum 8 caractères)
    if (strlen($password) < 8) {
        $passwordValid = false;
        $errorMessages[] = "Le mot de passe doit contenir au moins 8 caractères";
    }

    // verifier la présence d'une majuscule
    if (!preg_match('/[A-Z]/', $password)) {
        $passwordValid = false;
        $errorMessages[] = "Le mot de passe doit contenir au moins une majuscule";
    }

    // verifier la présence d'un caractère spécial
    if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        $passwordValid = false;
        $errorMessages[] = "Le mot de passe doit contenir au moins un caractère spécial (!@#$%^&*(),.?\":{}|<>)";
    }

    if (!$passwordValid) {
        $message = "<p style='color:red;'>" . implode("<br>", $errorMessages) . "</p>";
    } else {
        $users = json_decode(file_get_contents("users.json"), true);

        if (isset($users[$username])) {
            $message = "<p style='color:red;'>Identifiant déjà existant</p>";
        } else {
            $users[$username] = password_hash($password, PASSWORD_DEFAULT);
            file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));
            $message = "<p style='color:green;'>Compte créé avec succès</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout de compte</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <img src="logo.png" alt="Logo Sécurité" class="logo">
    <h2>Créer un compte</h2>

    <?php echo $message; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Nouvel identifiant" required>
        <input type="password" name="password" placeholder="Mot de passe" required>

        <div class="buttons">
            <button type="submit" name="register">Créer</button>
            <a href="index.php" class="btn">Se connecter</a>
        </div>
    </form>
</div>

</body>
</html>