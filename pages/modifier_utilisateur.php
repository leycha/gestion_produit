<?php
require_once('../includes/auth.php');
checkLogin();
checkRole("Administrateur");

include_once("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $nom = $_POST["Nom"];
    $role = $_POST["Role"];
    $statut = $_POST["statut"];

    // 🔥 récupérer ancienne image
    $sqlOld = "SELECT photo FROM utilisateurs WHERE id=?";
    $stmtOld = $PDO->prepare($sqlOld);
    $stmtOld->execute([$id]);
    $old = $stmtOld->fetch(PDO::FETCH_ASSOC);
    $photo = $old["photo"];

    // 🔥 si nouvelle image envoyée
    if (!empty($_FILES["photo"]["name"])) {

        $photo = $_FILES["photo"]["name"];
        $dossier = "../Photos/";

        if (!is_dir($dossier)) {
            mkdir($dossier);
        }

        move_uploaded_file($_FILES["photo"]["tmp_name"], $dossier . $photo);
    }

    // 🔥 update final
    $sql = "UPDATE utilisateurs 
            SET Nom=?, Role=?, statut=?, photo=? 
            WHERE id=?";

    $stmt = $PDO->prepare($sql);
    $stmt->execute([$nom, $role, $statut, $photo, $id]);

    header("Location: utilisateurs.php");
    exit();
}
?>