<?php

include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location : login.php");

}

$sql = "SELECT * FROM livres";
$stmt = $conn -> query($sql);
$livres = $stmt -> fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title> Bibliotheque </title>

</head>
<body>

<h2>Liste des livres</h2>
<a href = "ajouter.php">Ajouter un livre</a>
<br><br>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Année</th>
        <th>Disponibilité</th>
        <th>Actions</th>
    </tr>

    <?php foreach($livres as $livre) : ?>
    
    <tr>
        <td><?= $livre['id'] ?></td>

        <td><?= $livre['titre'] ?></td>

        <td><?= $livre['auteur'] ?></td>

        <td><?= $livre['annee_publication'] ?></td>

        <td>
            <?= $livre['disponible'] ? 'Disponible' : 'Emprunter' ?>
        </td>

        <td>

            <a href="modifier.php?id=<?= $livre['id'] ?>">
                Changer statut
            </a>

            <a href="supprimer.php?id=<?= $livre['id'] ?>"
               onclick="return confirm('Supprimer ce livre ?')">
               Supprimer
            </a>

        </td>
    </tr>

    <?php endforeach; ?>

</table>

<br>

<a href = "logout.php">Deconnexion</a>

</body>
</html>