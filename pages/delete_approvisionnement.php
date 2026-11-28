<?php
session_start();
require_once("../includes/auth.php");
checkLogin();
checkRole(["Administrateur"]);
include_once("../config.php");

if(isset($_POST['id'])){

    $id = $_POST['id'];

    // Supprimer les détails
    $sql = "DELETE FROM details_approvisionnement
            WHERE id_approvisionnement = ?";
    $stmt = $PDO->prepare($sql);
    $stmt->execute([$id]);

    // Supprimer l'approvisionnement
    $sql = "DELETE FROM approvisionnement
            WHERE id = ?";
    $stmt = $PDO->prepare($sql);
    $stmt->execute([$id]);

    $_SESSION['success'] = "Approvisionnement supprimé avec succès";
}

header("Location: approvisionnements.php");
exit();
?>