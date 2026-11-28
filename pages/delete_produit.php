<?php
session_start();
require_once("../includes/auth.php");

checkLogin();
checkRole("Administrateur");
include_once("../config.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: connexion.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST["id"];
    
    $sql = "DELETE FROM produit WHERE id = ?";
    $stmt = $PDO->prepare($sql);
    $stmt->execute([$id]);
    
    $_SESSION["success"] = "Produit supprimé avec succès ✅";
    header("Location: produits.php");
    exit();
}
?>