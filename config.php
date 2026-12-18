
<?php

$host = "localhost";
$dbname = "gestion_boutique";
$user = "root";
$password = "";

try {
    $PDO = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    $PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

?>
