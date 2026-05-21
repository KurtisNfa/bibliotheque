<?php
include 'config.php';

if(isset($_GET['id'])) {

$id = $_GET['id'];

$sql = "UPDATE livres SET disponible = NOT disponible WHERE id = ?";

$stmt = $conn -> prepare($sql);

$stmt -> execute([$id]);
}

header("Location : dashboard.php");
?>