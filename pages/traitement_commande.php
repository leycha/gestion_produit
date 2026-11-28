<?php
session_start();
include_once("../config.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // ================= CREATION CLIENT =================

if(empty($_POST['id_client'])){

    $Nom = $_POST['Nom'];
    $Adresse = $_POST['Adresse'];
    $Telephone = $_POST['Telephone'];

    // VERIFIER SI LE NUMERO EXISTE
    $sqlCheck = "SELECT id FROM utilisateurs WHERE Telephone = ?";
    $stmtCheck = $PDO->prepare($sqlCheck);
    $stmtCheck->execute([$Telephone]);

    if($stmtCheck->rowCount() > 0){

        $_SESSION["tel"] = "❌ Ce numéro est déjà utilisé.";

        header("Location: commandes.php");
        exit();

    }

    // INSERTION CLIENT
    $sqlClient = "INSERT INTO utilisateurs(Nom, Adresse, Telephone, Role, statut)
                  VALUES(?, ?, ?, 'client', 'en-attente')";

    $stmtClient = $PDO->prepare($sqlClient);
    $stmtClient->execute([$Nom, $Adresse, $Telephone]);

    $id_client = $PDO->lastInsertId();

}else{

    $id_client = $_POST['id_client'];

}
    
// PRODUITS
// =========================================

$produits = $_POST["produit"];
$quantites = $_POST["quantite"];
$prixs = $_POST["prix"];

for($i = 0; $i < count($produits); $i++){

    if(empty($produits[$i])) continue;

    $id_produit = $produits[$i];
    $quantite = $quantites[$i];

    $sqlStock = "SELECT Stock, nom FROM produit WHERE id = ?";
    $stmtStock = $PDO->prepare($sqlStock);
    $stmtStock->execute([$id_produit]);

    $produit = $stmtStock->fetch(PDO::FETCH_ASSOC);

    if(!$produit){
        $_SESSION["error"] = "Produit introuvable.";
        header("Location: commandes.php");
        exit();
    }

    if($quantite > $produit['Stock']){
        $_SESSION["error"] =
        "Stock insuffisant pour le produit : "
        .$produit['nom'];

        header("Location: commandes.php");
        exit();
    }
}
$sqlCommande = "INSERT INTO commande
(date_creation, etat, id_utilisateurs, id_vendeur)
VALUES
(NOW(), 'en-cours', :id_utilisateurs, :id_vendeur)";

$stmtCommande = $PDO->prepare($sqlCommande);

$stmtCommande->execute([
    ":id_utilisateurs" => $id_client,
    ":id_vendeur" => $_SESSION['id']
]);

$id_commande = $PDO->lastInsertId();
for($i = 0; $i < count($produits); $i++){

    if(empty($produits[$i])) continue;

    $id_produit = $produits[$i];
    $prix = $prixs[$i];
    $quantite = $quantites[$i];
    $total = $prix * $quantite;

    $sqlDetail = "INSERT INTO details_commande
    (id_commande, id_produit, prix, quantite, total)
    VALUES (?, ?, ?, ?, ?)";

    $stmtDetail = $PDO->prepare($sqlDetail);

    $stmtDetail->execute([
        $id_commande,
        $id_produit,
        $prix,
        $quantite,
        $total
    ]);
}
header("Location: commandes.php");
exit();
}
?>