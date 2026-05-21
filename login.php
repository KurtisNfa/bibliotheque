<?php

include 'config.php';

if(isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM utilisateurs WHERE email = ?";
    $stmt = $conn -> prepare($sql);
    $stmt -> execute([$email]);

    $user = $stmt -> fetch();

    if ($user && password_verify($password , $user["mot_de_passe"])) {

        $_SESSION['user'] = $user['nom'];

        header("Location: dashboard.php");
    }

    else {
        echo "Email ou mot de passe incorrect";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Connexion</title>
</head>
<body>

<h2>Connexion</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="password" name="password" placeholder="Mot de passe" required><br><br>

    <button type="submit" name="login">Se connecter</button>
</form>

</body>
</html>