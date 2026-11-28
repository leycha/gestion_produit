<?php
// ✅ CORRECTION 1 : session_start() était absent
session_start();
include_once("config.php");
// ✅ CORRECTION 2 : PDO::ATTR_ERRMODE déjà dans config.php, supprimé ici

try {

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nom     = trim($_POST["nom"]);
        $adresse = trim($_POST["adresse"]);
        $code    = trim($_POST["code"]);
        $tel     = trim($_POST["tel"]);
        $role    = trim($_POST["role"]);
        $statut  = "valide"; // ajout admin direct depuis l'interface

        // ✅ CORRECTION 3 : valider les champs avant toute requête
        if (empty($nom) || empty($adresse) || empty($code) || empty($tel) || empty($role)) {
            $_SESSION["tel"] = "Tous les champs sont obligatoires ⚠️";
            header("Location: /gestion_boutique/pages/utilisateurs.php");
            exit;
        }

        // Vérifier le doublon de téléphone
        $verify = "SELECT id FROM utilisateurs WHERE Telephone = :telephone";
        $chek   = $PDO->prepare($verify);
        $chek->execute([":telephone" => $tel]);
        if ($chek->rowCount() > 0) {
            $_SESSION["tel"] = "Ce téléphone est déjà utilisé ❌";
            header("Location: /gestion_boutique/pages/utilisateurs.php");
            exit;
        }

        // Gestion de l'image
        $nomimage = $_FILES["image"]["name"] ?? "";
        $dossier  = "Photos";

        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        if (!empty($nomimage)) {
            $chemin = $dossier . "/" . basename($nomimage);
            move_uploaded_file($_FILES["image"]["tmp_name"], $chemin);
        }

        $codehash = password_hash($code, PASSWORD_DEFAULT);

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

        $_SESSION["R"] = "Utilisateur ajouté avec succès ✅";
        // ✅ CORRECTION 4 : un seul header() à la fin, plus de doublon
        header("Location: /gestion_boutique/pages/utilisateurs.php");
        exit;
    }

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
