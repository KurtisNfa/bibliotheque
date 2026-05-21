<?php
include 'config.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

$sql = "DELETE FROM livres WHERE id = ?";

$stmt = $conn -> prepare($sql);

$stmt -> execute([$id]);
}

header("Location : dashboard.php");
?>