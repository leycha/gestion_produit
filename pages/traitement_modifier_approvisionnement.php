<?php

session_start();
require_once("../includes/auth.php");
checkLogin();
checkRole(["Administrateur"]);
include_once("../config.php");

$id = $_POST['id'];
$quantite = $_POST['quantite'];
$prix = $_POST['prix_achat'];

$total = $quantite * $prix;

$sql = "
UPDATE details_approvisionnement
SET
quantite = ?,
prix_achat = ?,
total = ?
WHERE id = ?
";

$stmt = $PDO->prepare($sql);

$stmt->execute([
$quantite,
$prix,
$total,
$id
]);

$_SESSION['success'] =
"Approvisionnement modifié avec succès";

header("Location: approvisionnements.php");
exit();