<?php
include_once("../config.php");

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM commande WHERE id=?";
    $stmt = $PDO->prepare($sql);
    $stmt->execute([$id]);
}

header("Location: commandes.php");
exit();
?>
