<?php
session_start();
include_once("config.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tel  = trim($_POST["tel"]);
    $code = trim($_POST["code"]);

    if (!empty($code) && !empty($tel)) {

        $verify = "SELECT * FROM utilisateurs WHERE Telephone = :telephone";
        $chek   = $PDO->prepare($verify);
        $chek->execute([":telephone" => $tel]);
        $user = $chek->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($code, $user["Code"])) {

            // ✅ CORRECTION 2 : stocker les infos utiles en session
            $_SESSION["id"]    = $user["id"];
            $_SESSION["nom"]   = $user["Nom"];
            $_SESSION["role"]  = $user["Role"];
            $_SESSION["photo"] = $user["photo"];

            // ✅ CORRECTION 3 : redirection relative propre
            header("Location: pages/dashboard.php");
            exit;

        } else {
            $_SESSION["error"] = "Téléphone ou code incorrect ❌";
            header("Location: connexion.php");
            exit;
        }

    } else {
        $_SESSION["error"] = "Tous les champs doivent être remplis ⚠️";
        header("Location: connexion.php");
        exit;
    }
}
?>
