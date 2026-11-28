
<?php
session_start();
$role = $_SESSION['role'];
require_once("../includes/auth.php");

checkLogin();
checkRole("Administrateur");


include_once("../config.php");
// ================= FOURNISSEURS =================
$sqlFournisseur = "SELECT *
FROM utilisateurs
WHERE Role='fournisseur'
";

$stmtFournisseur = $PDO->prepare($sqlFournisseur);
$stmtFournisseur->execute();

$fournisseurs = $stmtFournisseur->fetchAll(PDO::FETCH_ASSOC);

// ================= PRODUITS =================
$sqlProduit = "SELECT * FROM produit";

$stmtProduit = $PDO->prepare($sqlProduit);
$stmtProduit->execute();

$produits = $stmtProduit->fetchAll(PDO::FETCH_ASSOC);

// ================= FILTRE =================
$categorieFiltre = $_GET['categorie'] ?? '';

// ================= PAGINATION =================
$parPage = 3;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1){
    $page = 1;
}

$debut = ($page - 1) * $parPage;

// ================= CONDITION FILTRE =================
$where = "";

if(!empty($categorieFiltre)){
    $where = "WHERE categorie.id = :categorie";
}

// ================= TOTAL DES ENREGISTREMENTS =================
$sqlCount = "
SELECT COUNT(*) AS total

FROM approvisionnement

INNER JOIN details_approvisionnement
ON approvisionnement.id = details_approvisionnement.id_approvisionnement

INNER JOIN produit
ON details_approvisionnement.id_produit = produit.id

INNER JOIN categorie
ON produit.id_categorie = categorie.id

$where
";

$stmtCount = $PDO->prepare($sqlCount);

if(!empty($categorieFiltre)){
    $stmtCount->bindValue(':categorie', $categorieFiltre);
}

$stmtCount->execute();

$total = $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];

$nbPages = ceil($total / $parPage);

// ================= APPROVISIONNEMENTS =================
$sql = "
SELECT
    approvisionnement.id,
    approvisionnement.date_approvisionnement,
    utilisateurs.Nom AS fournisseur,
    produit.nom AS nom_produit,
    produit.Photo AS image,
    categorie.nom AS nom_categorie,
    details_approvisionnement.quantite,
    details_approvisionnement.prix_achat,
    details_approvisionnement.total,
    details_approvisionnement.id AS id_detail

FROM approvisionnement

INNER JOIN utilisateurs
ON approvisionnement.id_fournisseur = utilisateurs.id

INNER JOIN details_approvisionnement
ON approvisionnement.id = details_approvisionnement.id_approvisionnement

INNER JOIN produit
ON details_approvisionnement.id_produit = produit.id

INNER JOIN categorie
ON produit.id_categorie = categorie.id

$where

ORDER BY approvisionnement.id DESC

LIMIT $debut, $parPage
";

$stmt = $PDO->prepare($sql);

if(!empty($categorieFiltre)){
    $stmt->bindValue(':categorie', $categorieFiltre);
}

$stmt->execute();

$appros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Approvisionnement</title>

<script src="https://cdn.tailwindcss.com"></script>

<link
href="https://cdn.jsdelivr.net/npm/daisyui@latest/dist/full.css"
rel="stylesheet"/>

</head>

<body class="bg-[#f8f8f8]">

<div class="drawer lg:drawer-open">

<input id="my-drawer-4"
type="checkbox"
class="drawer-toggle"/>

<!-- CONTENT -->
<div class="drawer-content flex flex-col">

<?php include("../compoment/dashboard.php"); ?>

<div class="p-6">

<!-- HEADER -->
<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">

<div>

<h1 class="text-3xl font-bold text-[#234b34]">
Gestion des Approvisionnements
</h1>

<p class="text-gray-500 mt-1">
Ajouter des produits en stock
</p>

</div>

<?php if($role === "Administrateur"): ?>
<button
onclick="document.getElementById('modalAdd').showModal()"
class="bg-[#f7b500] hover:bg-yellow-500 text-[#234b34] font-bold px-6 py-3 rounded-2xl shadow-lg">

+ Nouvel Approvisionnement
</button>
<?php endif; ?>
</div>

<!-- MESSAGE -->
<?php if(isset($_SESSION['success'])): ?>

<div class="alert alert-success mb-5">
<?= $_SESSION['success']; ?>
</div>

<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>

<div class="alert alert-error mb-5">
<?= $_SESSION['error']; ?>
</div>

<?php unset($_SESSION['error']); endif; ?>

<?php
$categorieFiltre = $_GET['categorie'] ?? '';
?>

<form method="GET" class="mb-5">

<select
name="categorie"
class="select select-bordered">

<option value="">
Toutes les catégories
</option>

<?php
$sqlCat = "SELECT * FROM categorie";
$stmtCat = $PDO->prepare($sqlCat);
$stmtCat->execute();

foreach($stmtCat->fetchAll(PDO::FETCH_ASSOC) as $cat):
?>

<option
value="<?= $cat['id'] ?>"
<?= ($categorieFiltre == $cat['id']) ? 'selected' : '' ?>>

<?= $cat['Nom'] ?>

</option>

<?php endforeach; ?>

</select>

<button class="btn bg-green-900 hover:bg-yellow-600 text-white px-4 py-3 rounded-2xl font-bold">
Filtrer
</button>

</form>

<!-- CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

<?php foreach($appros as $val): ?>

<div class="bg-white rounded-3xl shadow-xl p-5 border">

<!-- IMAGE CLIQUABLE -->
<div class="cursor-pointer"
onclick='openModal(<?= json_encode($val) ?>)'>

<img
src="../pages/Images/<?= $val['image'] ?>"
class="w-full h-48 object-cover rounded-2xl hover:scale-105 transition"
style="height: 300px">

</div>

<!-- INFOS -->
<div class="mt-4">

<h3 class="text-xl font-bold text-[#234b34]">
<?= "Approvisionnement en : <br>" .$val['nom_categorie'] ?>
</h3>

<p class="text-gray-500 text-sm">
<?= "Le : " .$val['date_approvisionnement'] ?>
</p>
</div>  <br> 
<!-- ACTIONS -->
<div class="flex gap-3">
<?php if($role === "Administrateur"): ?>

<!-- MODIFIER -->
<button
onclick='openModalEdit(<?= json_encode($val) ?>)'
class="bg-yellow-600 hover:bg-green-900 text-white px-4 py-3 rounded-2xl font-bold">

Modifier
</button>

<!-- SUPPRIMER -->
<form
method="POST"
action="delete_approvisionnement.php"
onsubmit="return confirm('Supprimer cet approvisionnement ?')"
class="flex-1">

<input type="hidden" name="id" value="<?= $val['id'] ?>">

<button
type="submit"
class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-3 rounded-2xl font-bold"
style="width: 40%">

Supprimer

</button>

</form>

<?php else: ?>

<p class="text-gray-400 italic">Lecture seule</p>

<?php endif; ?>
</div>
</div>

<?php endforeach; ?>

</div>
<div class="flex justify-center gap-2 mt-6">

<?php for($i=1; $i<=$nbPages; $i++): ?>

<a
href="?page=<?= $i ?>&categorie=<?= $categorieFiltre ?>"
class="btn <?= ($page==$i)?:'' ?>"
style="background-color: orange">

<?= $i ?>

</a>

<?php endfor; ?>

</div>

<!-- ================= MODAL AJOUT ================= -->
 <?php if($role === "Administrateur"): ?>
<dialog id="modalAdd" class="modal">

<div class="modal-box max-w-6xl rounded-3xl bg-white">

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">

<h2 class="text-3xl font-bold text-[#234b34]">
Nouvel Approvisionnement
</h2>

<form method="dialog">
<button class="btn btn-circle btn-sm">
✕
</button>
</form>

</div>

<form
method="POST"
action="traitement_approvisionnement.php">

<!-- ================= FOURNISSEUR ================= -->
<div class="bg-[#f8f8f8] p-5 rounded-2xl mb-6">

<h3 class="text-xl font-bold text-[#234b34] mb-4">
Informations Fournisseur
</h3>
<!-- SELECT FOURNISSEUR -->
<select
id="selectFournisseur"
name="id_fournisseur"
class="select select-bordered w-full mb-4">

<option value="">Sélectionner un fournisseur</option>
<option value="nouveau">+ Nouveau fournisseur</option>

<?php foreach($fournisseurs as $f): ?>

<option value="<?= $f['id'] ?>">
<?= $f['Nom'] ?>
</option>

<?php endforeach; ?>

</select>

<!-- BOUTON NOUVEAU FOURNISSEUR -->
<button
type="button"
onclick="toggleNewFournisseur()"
class="btn bg-[#f7b500] border-none mb-4">

+ Nouveau Fournisseur

</button>

<!-- NOUVEAU FOURNISSEUR -->
<div
id="newFournisseurFields"
class="hidden grid md:grid-cols-3 gap-4">

<input
type="text"
name="nom_fournisseur"
placeholder="Nom fournisseur"
class="input input-bordered w-full">

<input
type="text"
name="adresse_fournisseur"
placeholder="Adresse"
class="input input-bordered w-full">

<input
type="text"
name="telephone_fournisseur"
placeholder="Téléphone"
class="input input-bordered w-full">

</div>

</div>

<!-- ================= PRODUITS ================= -->
<div class="bg-[#f8f8f8] p-5 rounded-2xl">

<div class="flex justify-between items-center mb-4">

<h3 class="text-xl font-bold text-[#234b34]">
Produits
</h3>

<button
type="button"
onclick="ajouterProduit()"
class="btn bg-[#f7b500] border-none">

+ Ajouter Produit

</button>

</div>

<div id="container-produits">

<!-- LIGNE -->
<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4 produit-item">

<!-- PRODUIT -->
<div>

<label class="font-bold">
Produit
</label>

<select
name="produit[]"
class="select select-bordered w-full mt-2">
<option value="">
Sélectionner un produit
</option>
<?php foreach($produits as $p): ?>

<option value="<?= $p['id'] ?>">
<?= $p['nom'] ?>
</option>

<?php endforeach; ?>

</select>

</div>

<!-- PRIX -->
<div>

<label class="font-bold">
Prix Achat
</label>

<input
type="number"
name="prix[]"
class="input input-bordered w-full mt-2"
required>

</div>

<!-- QUANTITE -->
<div>

<label class="font-bold">
Quantité
</label>

<input
type="number"
name="quantite[]"
class="input input-bordered w-full mt-2"
required>

</div>

<!-- TOTAL -->
<div>

<label class="font-bold">
Total
</label>

<input
type="text"
class="input input-bordered w-full mt-2 total"
readonly>

</div>

<!-- DELETE -->
<div class="flex items-end">

<button
type="button"
onclick="supprimerProduit(this)"
class="btn bg-red-500 border-none text-white w-full" >

Supprimer

</button>

</div>

</div>

</div>

</div>

<!-- BTN -->
<button
type="submit"
class="bg-[#234b34] hover:bg-[#1b3b29] text-white w-full py-4 rounded-2xl text-lg font-bold mt-6">

Enregistrer Approvisionnement

</button>
<button
type="button"
onclick="document.getElementById('modalAdd').close()"
class="btn w-full mt-3">

Annuler

</button>


</form>

</div>

</dialog>
<?php endif; ?>
<?php if($role === "Administrateur"): ?>
<dialog id="modalDetail" class="modal">

<div class="modal-box max-w-2xl rounded-3xl" style="width: 30%">

<h2 class="text-3xl font-bold text-[#234b34] mb-4">
Détails Approvisionnement
</h2>

<img id="m_image" class="w-full h-60 object-cover rounded-2xl mb-4"
style="width: 20%; height: 80px;">

<p><b>Produit :</b> <span id="m_nom"></span></p>
<p><b>Fournisseur :</b> <span id="m_fournisseur"></span></p>
<p><b>Date :</b> <span id="m_date"></span></p>
<p><b>Quantité :</b> <span id="m_qte"></span></p>
<p><b>Prix Achat :</b> <span id="m_prix"></span></p>
<p><b>Total :</b> <span id="m_total"></span></p>

<div class="mt-6 text-right">
<button class="btn" onclick="document.getElementById('modalDetail').close()">
Fermer
</button>
</div>

</div>

</dialog>
<?php endif; ?>
</div>
<?php if($role === "Administrateur"): ?>
<dialog id="modalEdit" class="modal">

<div class="modal-box">

<h3 class="font-bold text-2xl mb-4">
Modifier Approvisionnement
</h3>

<form method="POST"
action="traitement_modifier_approvisionnement.php">

<input
type="hidden"
name="id"
id="edit_id">

<div class="mb-4">

<label class="font-bold">
Produit
</label>

<input
type="text"
id="edit_produit"
class="input input-bordered w-full"
readonly>

</div>

<div class="mb-4">

<label class="font-bold">
Quantité
</label>

<input
type="number"
name="quantite"
id="edit_quantite"
class="input input-bordered w-full"
required>

</div>

<div class="mb-4">

<label class="font-bold">
Prix Achat
</label>

<input
type="number"
name="prix_achat"
id="edit_prix"
class="input input-bordered w-full"
required>

</div>

<button
type="submit"
class="btn bg-green-600 text-white w-full">

Enregistrer

</button>

</form>

<form method="dialog" class="mt-3">
<button class="btn w-full">
Annuler
</button>
</form>

</dialog>
<?php endif; ?>
</div>
<!-- SIDEBAR -->
<?php include("../compoment/sidebar.php"); ?>

</div>

<!-- SCRIPT -->
<script>
    // ================= FOURNISSEUR =================
    function toggleNewFournisseur() {

    let div = document.getElementById("newFournisseurFields");

    div.classList.toggle("hidden");

    let select = document.getElementById("selectFournisseur");

    if (!div.classList.contains("hidden")) {

        select.value = "nouveau";

    } else {

        select.value = "";

    }
}

// ================= AJOUT PRODUIT =================
function ajouterProduit(){

let item =
document.querySelector(".produit-item");

let clone =
item.cloneNode(true);

clone.querySelectorAll("input").forEach(input => {

if(!input.classList.contains("total")){

input.value = "";

}else{

input.value = "";

}

});

document
.getElementById("container-produits")
.appendChild(clone);

ajouterEvents();

}

// ================= DELETE =================
function supprimerProduit(btn){

let items =
document.querySelectorAll(".produit-item");

if(items.length > 1){

btn.closest(".produit-item").remove();

}

}

// ================= CALCUL TOTAL =================
function ajouterEvents(){

document
.querySelectorAll(".produit-item")
.forEach(item => {

let prix =
item.querySelector("input[name='prix[]']");

let quantite =
item.querySelector("input[name='quantite[]']");

let total =
item.querySelector(".total");

function calculer(){

let p = parseFloat(prix.value) || 0;

let q = parseFloat(quantite.value) || 0;

total.value = p * q;

}

prix.addEventListener("input", calculer);

quantite.addEventListener("input", calculer);

});

}

ajouterEvents();
function openModal(data){
document.getElementById("m_image").src =
"../pages/Images/" + data.image;

document.getElementById("m_nom").innerText = data.nom_produit;
document.getElementById("m_fournisseur").innerText = data.fournisseur;
document.getElementById("m_date").innerText = data.date_approvisionnement;
document.getElementById("m_qte").innerText = data.quantite;
document.getElementById("m_prix").innerText = data.prix_achat + " FCFA";
document.getElementById("m_total").innerText = data.total + " FCFA";

document.getElementById("modalDetail").showModal();

}
function openModalEdit(data){

document.getElementById("edit_id").value =
data.id_detail;

document.getElementById("edit_produit").value =
data.nom_produit;

document.getElementById("edit_quantite").value =
data.quantite;

document.getElementById("edit_prix").value =
data.prix_achat;

document.getElementById("modalEdit").showModal();

}

</script>

</body>
</html>