<?php
session_start();
require_once("../includes/auth.php");

checkLogin();
checkRole("Administrateur");
include_once("../config.php");

if(isset($_POST['id'])){

$id = $_POST['id'];

$sql = "DELETE FROM utilisateurs WHERE id = ?";
$stmt = $PDO->prepare($sql);

$delete = $stmt->execute([$id]);

if($delete){

$_SESSION['success'] = "Fournisseur supprimé";

}else{

$_SESSION['error'] = "Erreur suppression";

}

}else{

$_SESSION['error'] = "ID introuvable";

}

header("Location: fournisseurs.php");
exit();
?>