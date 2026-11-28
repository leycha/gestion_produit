<?php
include_once("../config.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

  $nom = $_POST["nom"];


  // Vérification
  if(empty($nom)){
    echo "champ obligatoire";
    exit;
  }
  // INSERTION
  $sql = "INSERT INTO categorie (Nom)
          VALUES (?)";

  $stmt = $PDO->prepare($sql);
  $stmt->execute([$nom]);

  header("Location:produits.php");
  exit;
}