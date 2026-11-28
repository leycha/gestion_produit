<?php
include_once("../config.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "UPDATE commande 
            SET etat='annulée' 
            WHERE id=?";

    $stmt = $PDO->prepare($sql);
    $stmt->execute([$id]);

    echo "Commande annulée";
}
?>