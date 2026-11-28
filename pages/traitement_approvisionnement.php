<?php
session_start();
require_once("../includes/auth.php");
checkLogin();
checkRole(["Administrateur"]);
include_once("../config.php");
$PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// ================= VERIFICATION =================
if(

isset($_POST["id_fournisseur"]) &&
isset($_POST["produit"]) &&
isset($_POST["prix"]) &&
isset($_POST["quantite"])

){
if($_POST["id_fournisseur"] == "nouveau"){

    $nom = trim($_POST["nom_fournisseur"]);
    $adresse = trim($_POST["adresse_fournisseur"]);
    $telephone = trim($_POST["telephone_fournisseur"]);

    // Vérifier si le téléphone existe déjà
    $sqlCheck = "
    SELECT id
    FROM utilisateurs
    WHERE Telephone = ?
    ";

    $stmtCheck = $PDO->prepare($sqlCheck);
    $stmtCheck->execute([$telephone]);

    if($stmtCheck->rowCount() > 0){

        $_SESSION['error'] = "Ce numéro de téléphone existe déjà.";

        header("Location: approvisionnements.php");
        exit();
    }

    // Générer un code à 4 chiffres
    $code = rand(1000,9999);

    // Hasher le code
    $codeHash = password_hash($code, PASSWORD_DEFAULT);

    // Insertion fournisseur
    $sqlNew = "
    INSERT INTO utilisateurs(
        Nom,
        Adresse,
        Telephone,
        Role,
        Code,
        statut
    )
    VALUES(?,?,?,?,?,?)
    ";

    $stmtNew = $PDO->prepare($sqlNew);

    $stmtNew->execute([
        $nom,
        $adresse,
        $telephone,
        'fournisseur',
        $codeHash,
        'en-attente'
    ]);

    $id_fournisseur = $PDO->lastInsertId();

    // Facultatif : afficher le code généré
    $_SESSION['success'] =
    "Fournisseur ajouté avec succès. Code fournisseur : ".$code;


}else{

$id_fournisseur = $_POST["id_fournisseur"];

}

// ================= UTILISATEUR CONNECTE =================
$id_utilisateur = $_SESSION["id"];

// ================= INSERT APPROVISIONNEMENT =================
$sql = "
INSERT INTO approvisionnement(
id_fournisseur,
id_utilisateur
)

VALUES(?,?)
";

$stmt = $PDO->prepare($sql);

$stmt->execute([

$id_fournisseur,
$id_utilisateur

]);

// ================= ID APPRO =================
$id_approvisionnement = $PDO->lastInsertId();

// ================= TABLEAUX =================
$produits = $_POST["produit"];
$prix = $_POST["prix"];
$quantites = $_POST["quantite"];

// ================= BOUCLE =================
for($i = 0; $i < count($produits); $i++){

$id_produit = $produits[$i];

$prix_achat = $prix[$i];

$quantite = $quantites[$i];

// ignorer champs vides
if(
empty($id_produit) ||
empty($prix_achat) ||
empty($quantite)
){
continue;
}

// ================= TOTAL =================
$total = $prix_achat * $quantite;

// ================= INSERT DETAILS =================
$sqlDetail = "
INSERT INTO details_approvisionnement(
id_approvisionnement,
id_produit,
prix_achat,
quantite,
total
)

VALUES(?,?,?,?,?)
";

$stmtDetail = $PDO->prepare($sqlDetail);

$stmtDetail->execute([

$id_approvisionnement,
$id_produit,
$prix_achat,
$quantite,
$total

]);

// ================= UPDATE STOCK =================
$sqlStock = "
UPDATE produit
SET stock = stock + ?
WHERE id = ?
";

$stmtStock = $PDO->prepare($sqlStock);

$stmtStock->execute([

$quantite,
$id_produit

]);

}

// ================= SUCCESS =================
$_SESSION['success'] =
"Approvisionnement ajouté avec succès";

header("Location: approvisionnements.php");
exit();

}else{

$_SESSION['error'] =
"Tous les champs sont obligatoires";

header("Location: approvisionnements.php");
exit();

}
?>