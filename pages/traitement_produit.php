<?php
session_start();
require_once("../includes/auth.php");

checkLogin();
checkRole("Administrateur");
include_once("../config.php");

$nom = $_POST["nom"];
$prix = $_POST["Prix"];
$stock = $_POST["Stock"];
$seuil = $_POST["seuil"];
$id_categorie = $_POST["id_categorie"];

if(
    empty($nom) ||
    empty($prix) ||
    empty($stock) ||
    empty($seuil) ||
    empty($id_categorie)
){
    echo "Tous les champs sont obligatoires";
}

$image = $_FILES["Photo"]["name"];
$tmp = $_FILES["Photo"]["tmp_name"];

move_uploaded_file($tmp, "Images/" . $image);

$sql = "INSERT INTO produit(nom, Prix, Stock, seuil, Photo, id_categorie)
VALUES(?,?,?,?,?,?)";

$stmt = $PDO->prepare($sql);

$stmt->execute([
    $nom,
    $prix,
    $stock,
    $seuil,
    $image,
    $id_categorie
]);

header("Location: produits.php");
exit;
?>