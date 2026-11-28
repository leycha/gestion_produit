<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/**
 * Vérifie si l'utilisateur est connecté
 */
function checkLogin() {
    if (!isset($_SESSION['id'])) {
        header("Location: ../connexion.php");
        exit();
    }
}
function checkRole($roles){

    if(!isset($_SESSION['role'])){
        header("Location: ../unauthorized.php");
        exit();
    }

    if(is_array($roles)){

        if(!in_array($_SESSION['role'], $roles)){
            header("Location: ../unauthorized.php");
            exit();
        }

    }else{

        if($_SESSION['role'] != $roles){
            header("Location: ../unauthorized.php");
            exit();
        }

    }
}
?>