<?php
session_start();
require_once("../includes/auth.php");

checkLogin();
checkRole("Administrateur");
include_once("../config.php");

if(
    isset($_POST['nom']) &&
    isset($_POST['adresse']) &&
    isset($_POST['telephone']) &&
    isset($_POST['Code'])
){

    $nom = trim($_POST['nom']);
    $adresse = trim($_POST['adresse']);
    $telephone = trim($_POST['telephone']);
    $code = trim($_POST['Code']);

    // Vérification téléphone existant
    $sqlCheck = "
    SELECT id
    FROM utilisateurs
    WHERE Telephone = ?
    ";

    $stmtCheck = $PDO->prepare($sqlCheck);
    $stmtCheck->execute([$telephone]);

    if($stmtCheck->rowCount() > 0){

        $_SESSION['error'] =
        'Ce numéro de téléphone existe déjà';

        header("Location: fournisseurs.php");
        exit();
    }

    // Hash du code
    $codeHash = password_hash($code, PASSWORD_DEFAULT);

    // ================= PHOTO =================
    $photo = "";

    if(
        isset($_FILES['photo']) &&
        $_FILES['photo']['error'] == 0
    ){

        $photo = time() . "_" . basename($_FILES['photo']['name']);

        $tmp = $_FILES['photo']['tmp_name'];

        move_uploaded_file(
            $tmp,
            "../Photos/" . $photo
        );
    }

    // ================= INSERT =================
    $sql = "
    INSERT INTO utilisateurs
    (
        Nom,
        Adresse,
        Telephone,
        Role,
        Code,
        photo,
        statut
    )
    VALUES
    (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?
    )
    ";

    $stmt = $PDO->prepare($sql);

    $insert = $stmt->execute([
        $nom,
        $adresse,
        $telephone,
        'fournisseur',
        $codeHash,
        $photo,
        'en-attente'
    ]);

    if($insert){

        $_SESSION['success'] =
        'Fournisseur ajouté avec succès';

    }else{

        $_SESSION['error'] =
        'Erreur ajout fournisseur';

    }

}else{

    $_SESSION['error'] =
    'Tous les champs sont obligatoires';

}

header("Location: fournisseurs.php");
exit();
?>