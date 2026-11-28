<?php
session_start();
include_once("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ✅ CORRECTION 1 : trim() pour éviter les espaces involontaires
    $nom     = trim($_POST["nom"]);
    $adresse = trim($_POST["adresse"]);
    $code    = trim($_POST["code"]);
    $tel     = trim($_POST["tel"]);
    $role    = trim($_POST["role"]);

    // ✅ CORRECTION 2 : valider les champs AVANT toute requête BDD
    if (empty($nom) || empty($adresse) || empty($code) || empty($tel) || empty($role)) {
        $_SESSION["tel"] = "Tous les champs sont obligatoires ⚠️";
        header("Location: inscription.php");
        exit;
    }

    // ✅ CORRECTION 3 : vérifier le doublon de téléphone
    $verify = "SELECT id FROM utilisateurs WHERE Telephone = :telephone";
    $chek   = $PDO->prepare($verify);
    $chek->execute([":telephone" => $tel]);
    if ($chek->rowCount() > 0) {
        $_SESSION["tel"] = "Ce téléphone est déjà utilisé ❌";
        header("Location: inscription.php");
        exit;
    }

    // Gestion de l'image
    $nomimage = $_FILES["image"]["name"] ?? "";
    $dossier  = "Photos";

    if (!is_dir($dossier)) {
        mkdir($dossier, 0755, true);
    }

    // ✅ CORRECTION 4 : ne déplacer l'image que si elle existe
    if (!empty($nomimage)) {
        $chemin = $dossier . "/" . basename($nomimage); // basename() sécurise le nom
        move_uploaded_file($_FILES["image"]["tmp_name"], $chemin);
    }

    $codehash = password_hash($code, PASSWORD_DEFAULT);

    // Statut selon le rôle
    $statut = ($role === "admin") ? "valide" : "en-attente";

    $sql = "INSERT INTO utilisateurs (Nom, Adresse, Telephone, Role, Code, photo, statut) 
            VALUES (:nom, :adresse, :telephone, :role, :code, :photo, :statut)";
    $stmt = $PDO->prepare($sql);
    $stmt->execute([
        ":nom"       => $nom,
        ":adresse"   => $adresse,
        ":telephone" => $tel,
        ":role"      => $role,
        ":code"      => $codehash,
        ":photo"     => $nomimage,
        ":statut"    => $statut
    ]);

    $_SESSION["R"] = "Inscription réussie ✅";
    header("Location: inscription.php");
    exit;
}
?>
