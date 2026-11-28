<?php

include_once("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_commande = $_POST["id"];

    // ================= RECUPERER ID CLIENT =================

    $sqlCommande = "SELECT id_utilisateurs FROM commande WHERE id = :id";
    $stmtCommande = $PDO->prepare($sqlCommande);
    $stmtCommande->execute([
        ":id" => $id_commande
    ]);

    $commande = $stmtCommande->fetch(PDO::FETCH_ASSOC);

    $id_client = $commande["id_utilisateurs"];

    // ================= MODIFIER CLIENT =================

    $sqlClient = "UPDATE utilisateurs SET
    Nom = :Nom,
    Telephone = :Telephone,
    Adresse = :Adresse
    WHERE id = :id";

    $stmtClient = $PDO->prepare($sqlClient);

    $stmtClient->execute([

        ":Nom" => $_POST["NomClient"],
        ":Telephone" => $_POST["TelephoneClient"],
        ":Adresse" => $_POST["AdresseClient"],
        ":id" => $id_client

    ]);

    // ================= MODIFIER DETAILS =================

    if(isset($_POST["detail_id"])){

        foreach($_POST["detail_id"] as $index => $detail_id){

            $id_produit = $_POST["produit"][$index];
            $prix = $_POST["prix"][$index];
            $quantite = $_POST["quantite"][$index];
            $total = $prix * $quantite;

            $sqlDetail = "UPDATE details_commande SET
            id_produit = :id_produit,
            prix = :prix,
            quantite = :quantite,
            total = :total
            WHERE id = :id";

            $stmtDetail = $PDO->prepare($sqlDetail);

            $stmtDetail->execute([

                ":id_produit" => $id_produit,
                ":prix" => $prix,
                ":quantite" => $quantite,
                ":total" => $total,
                ":id" => $detail_id

            ]);
        }
    }

    // ================= AJOUT NOUVEAUX PRODUITS =================

    if(isset($_POST["produit_new"])){

        foreach($_POST["produit_new"] as $index => $id_produit){

            if(empty($id_produit)){
                continue;
            }

            $prix = $_POST["prix_new"][$index];
            $quantite = $_POST["quantite_new"][$index];
            $total = $prix * $quantite;

            $sqlInsert = "INSERT INTO details_commande
            (id_commande, id_produit, prix, quantite, total)
            VALUES
            (:id_commande, :id_produit, :prix, :quantite, :total)";

            $stmtInsert = $PDO->prepare($sqlInsert);

            $stmtInsert->execute([

                ":id_commande" => $id_commande,
                ":id_produit" => $id_produit,
                ":prix" => $prix,
                ":quantite" => $quantite,
                ":total" => $total

            ]);
        }
    }

    header("Location: commandes.php");
    exit;
}
?>
