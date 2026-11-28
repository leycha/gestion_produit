<?php
require_once("../includes/auth.php");

checkLogin();
checkRole("Administrateur");

include_once("../config.php");

// ================= VERIFICATION ID =================
if(!isset($_POST["id"])) {
    die("ID introuvable");
}

$id = $_POST["id"];

// ================= SUPPRIMER DETAILS =================

$sqlDetails = " DELETE details_commande FROM details_commande 
INNER JOIN commande 
ON details_commande.id_commande = commande.id
WHERE commande.id_utilisateurs = :id ";

$stmtDetails = $PDO->prepare($sqlDetails);
$stmtDetails->execute([
    ":id" => $id
]);

// ================= SUPPRIMER COMMANDES =================

$sqlCommande = "
DELETE FROM commande
WHERE id_utilisateurs = :id
";

$stmtCommande = $PDO->prepare($sqlCommande);
$stmtCommande->execute([
    ":id" => $id
]);

// ================= SUPPRIMER UTILISATEUR =================

$sqlUser = "DELETE FROM utilisateurs WHERE id = :id ";
$stmtUser = $PDO->prepare($sqlUser);
$stmtUser->execute([
    ":id" => $id
]);

header("Location: utilisateurs.php");
exit();

?>