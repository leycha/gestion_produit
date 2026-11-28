<?php
session_start();

include_once("../config.php");

// VERIFIER SI FORMULAIRE ENVOYE
if(
    isset($_POST["nom"]) &&
    isset($_POST["adresse"]) &&
    isset($_POST["tel"]) &&
    isset($_POST["code"])
){

    $nom = trim($_POST["nom"]);
    $adresse = trim($_POST["adresse"]);
    $tel = trim($_POST["tel"]);
    $code = password_hash($_POST["code"], PASSWORD_DEFAULT);

    // ROLE
    $role = "fournisseur";

    // STATUT
    $statut = "en-attente";

    // ================= IMAGE =================

    $photo = "default.png";

    if(
        isset($_FILES["photo"]) &&
        $_FILES["photo"]["error"] == 0
    ){

        $tmpName = $_FILES["photo"]["tmp_name"];

        $nomImage = time() . "_" . $_FILES["photo"]["name"];

        move_uploaded_file(
            $tmpName,
            "../Photos/" . $nomImage
        );

        $photo = $nomImage;
    }

    // ================= INSERTION =================

    $sql = "
    INSERT INTO utilisateurs(
        Nom,
        Adresse,
        Telephone,
        code,
        Role,
        statut,
        photo
    )
    VALUES(?,?,?,?,?,?,?)
    ";

    $stmt = $PDO->prepare($sql);

    $stmt->execute([
        $nom,
        $adresse,
        $tel,
        $code,
        $role,
        $statut,
        $photo
    ]);

    // REDIRECTION
    header("Location: fournisseurs.php");
    exit();

}
?>