<?php

include_once("../config.php");

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    // RECUPERER DETAILS COMMANDE
    $sqlDetails = "SELECT *
                   FROM details_commande
                   WHERE id_commande=?";

    $stmtDetails = $PDO->prepare($sqlDetails);

    $stmtDetails->execute([$id]);

    $details = $stmtDetails->fetchAll(PDO::FETCH_ASSOC);

    // DIMINUER STOCK
    foreach($details as $d){

        $idProduit = $d['id_produit'];

        $quantite = $d['quantite'];

        $sqlStock = "UPDATE produit
                     SET Stock = Stock - ?
                     WHERE id=?";

        $stmtStock = $PDO->prepare($sqlStock);

        $stmtStock->execute([$quantite, $idProduit]);

    }

    // CHANGER ETAT COMMANDE
    $sql = "UPDATE commande
            SET etat='cloturée'
            WHERE id=?";

    $stmt = $PDO->prepare($sql);

    $stmt->execute([$id]);

    echo "ok";

    $numeroFacture = "FAC-".date("Ymd")."-".$id;

$check = $PDO->prepare("
SELECT * FROM factures
WHERE id_commande=?
");

$check->execute([$id]);

if($check->rowCount() == 0){

    $sqlFacture = "
    INSERT INTO factures(
        id_commande,
        numero_facture
    )
    VALUES(?,?)
    ";

    $stmtFacture = $PDO->prepare($sqlFacture);

    $stmtFacture->execute([
        $id,
        $numeroFacture
    ]);
}

}
?>