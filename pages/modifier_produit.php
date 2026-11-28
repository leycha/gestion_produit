<?php
session_start();
require_once("../includes/auth.php");

checkLogin();
checkRole("Administrateur");
include_once("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $nom = $_POST["nom"];
    $stock = $_POST["Stock"];
    $prix = $_POST["Prix"];
    $categorie = $_POST["id_categorie"];

    // 🔥 récupérer ancienne image
    $sqlOld = "SELECT Photo FROM produit WHERE id=?";
    $stmtOld = $PDO->prepare($sqlOld);
    $stmtOld->execute([$id]);
    $old = $stmtOld->fetch(PDO::FETCH_ASSOC);
    $photo = $old["Photo"];

    // 🔥 si nouvelle image envoyée
    if (!empty($_FILES["Photo"]["name"])) {

        $photo = $_FILES["Photo"]["name"];
        $dossier = "../Images/";

        if (!is_dir($dossier)) {
            mkdir($dossier);
        }

        move_uploaded_file($_FILES["Photo"]["tmp_name"], $dossier . $photo);
    }
 
    // 🔥 update final
    $sql = "UPDATE produit
            SET nom=?, Prix=?, Stock=?, Photo=?, id_categorie=? 
            WHERE id=?";

    $stmt = $PDO->prepare($sql);
    $stmt->execute([$nom, $prix, $stock, $photo, $categorie,  $id]);

    header("Location: produits.php");
    exit();
}
?>
