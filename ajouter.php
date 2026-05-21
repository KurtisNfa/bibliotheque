<?php
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location : login.php");

}

if (isset($_POST['ajouter'])) {

    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $annee = $_POST['annee'];

    $sql = "INSERT INTO livres (titres, auteur, annee_publication) VALUES (?, ?, ?)";

    $stmt = $conn -> prepare($sql);

    $stmt -> execute([$titres, $auteur, $annee]);

    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter livre</title>
</head>
<body>

<h2>Ajouter un livre</h2>
<form method = "POST">
    <input type = "text" name = "titre"
        placeholder="Titre" required><br><br>
    
    <input type = "text" name = "auteur"
        placeholder="Auteur" required><br><br>
    
    <input type = "number" name = "annee"
        placeholder="Année" required><br><br>
    
    <button type = "submit" name = "ajouter">
        Ajouter
    </button>
</form>

</body>
</html>