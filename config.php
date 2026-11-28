<?php

$host = "sql305.infinityfree.com"; // parfois fourni par l'hébergeur
$dbname = "if0_42261354_gestion_mangazin";
$user = "if0_42261354";
$password = "C2o0d0e1";

try {
    $PDO = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $user,
    $password
);
    $PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} 
catch(PDOException $e) {
    die($e->getMessage());
}
?>