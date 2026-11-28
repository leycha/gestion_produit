<?php
session_start();
require_once("../includes/auth.php");

checkLogin();
checkRole("Administrateur");
include_once("../config.php");

if(
isset($_POST['id']) &&
isset($_POST['nom']) &&
isset($_POST['adresse']) &&
isset($_POST['tel']) &&
isset($_POST['statut'])
){

$id = $_POST['id'];
$nom = trim($_POST['nom']);
$adresse = trim($_POST['adresse']);
$tel = trim($_POST['tel']);
$statut = trim($_POST['statut']);

// ================= UPDATE =================
$sql = "UPDATE utilisateurs
SET
Nom = ?,
Adresse = ?,
Telephone = ?,
statut = ?
WHERE id = ?
";

$stmt = $PDO->prepare($sql);

$ok = $stmt->execute([
$nom,
$adresse,
$tel,
$statut,
$id
]);

if($ok){

$_SESSION['success'] = "Fournisseur modifié avec succès";

}else{

$_SESSION['error'] = "Erreur modification";

}

}else{

$_SESSION['error'] = "Tous les champs sont obligatoires";

}

// retour
header("Location: fournisseurs.php");
exit();
?>