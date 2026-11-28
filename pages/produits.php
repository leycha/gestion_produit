<?php
session_start();
$role = $_SESSION['role'];
require_once("../includes/auth.php");

checkLogin();
checkRole(["Administrateur", "Vendeur"]);

include_once("../config.php");
// ==================== PRODUITS ====================
$sql = "SELECT produit.*, categorie.nom AS categorie_nom
        FROM produit
        JOIN categorie ON produit.id_categorie = categorie.id";

$stmt = $PDO->prepare($sql);
$stmt->execute();

$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ==================== CATEGORIES ====================
$sqlcategorie = "SELECT * FROM categorie";

$stmtcategorie = $PDO->prepare($sqlcategorie);
$stmtcategorie->execute();

$categorie = $stmtcategorie->fetchAll(PDO::FETCH_ASSOC);

// ==================== PAGINATION ====================
$parPage = 3;

$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;

$total = count($produits);

$totalpage = ceil($total / $parPage);

$debut = ($page - 1) * $parPage;

$tabPage = array_slice($produits, $debut, $parPage);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Produits</title>

<script src="https://cdn.tailwindcss.com"></script>

<link
href="https://cdn.jsdelivr.net/npm/daisyui@latest/dist/full.css"
rel="stylesheet"
/>

</head>

<body class="bg-[#f8f8f8]">

<div class="drawer lg:drawer-open">

<input id="my-drawer-4" type="checkbox" class="drawer-toggle" />

<!-- CONTENU -->
<div class="drawer-content flex flex-col">

<?php include("../compoment/dashboard.php"); ?>

<div class="flex-1 min-h-screen">

<!-- HEADER -->
<div class="bg-white px-8 py-6 flex justify-between items-center shadow-sm border-b border-gray-100">


<div class="flex gap-4 flex-wrap">

<!-- FILTRES -->
<div class="px-0 pt-0" style="width: 15%;">

<h1 class="text-2xl font-bold text-gray-500 mb-5">
Filtrer les produits
</h1>

<div class="flex gap-4 flex-wrap">

<input
type="text"
id="filtrecategorie"
placeholder="Filtrer par catégorie"
class="bg-white border border-gray-300 rounded-2xl px-5 py-4 w-72 focus:outline-none focus:ring-2 focus:ring-[#f7b500]"
>

<input
type="text"
id="filtreprix"
placeholder="Filtrer par prix"
class="bg-white border border-gray-300 rounded-2xl px-5 py-4 w-72 focus:outline-none focus:ring-2 focus:ring-[#f7b500]"
>


</div>
</div>
<?php if($role === "Administrateur"): ?>

<button onclick="document.getElementById('modalAdd').showModal()" 
class="bg-[#f7b500] hover:bg-yellow-500 text-[#234b34] px-6 py-3 font-bold shadow-lg transition"
style="height: 50px; margin-left: 600px" >
+ Ajouter Produit
</button>

<button onclick="document.getElementById('modalCategorie').showModal()" 
class="bg-[#234b34] hover:bg-[#1b3a29] text-white px-6 py-3 font-bold shadow-lg transition"
style="height: 50px">
+ Ajouter Catégorie
</button>

<?php endif; ?>

</div>

</div>



<!-- TITRE -->
<div class="text-center mt-2 mb-12">

<h1 class="text-5xl font-extrabold text-[#234b34]">
Nos Produits
</h1>

<p class="text-gray-500 mt-3">
Découvrez nos délicieuses créations
</p>

</div>

<!-- PRODUITS -->
<div class="grid md:grid-cols-3 gap-10 px-8 pb-16">

<?php foreach($tabPage as $p): ?>

<div
class="carte-produit bg-white rounded-[35px] overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 border border-gray-100"
data-categorie="<?= $p['categorie_nom']; ?>"
data-prix="<?= $p['Prix']; ?>"
>

<!-- IMAGE -->
<div class="relative overflow-hidden">

<img
src="Images/<?= $p['Photo']; ?>"
class="w-full h-[320px] object-cover hover:scale-105 transition duration-500"
>

<div class="absolute top-5 left-5">

<span class="bg-[#234b34] text-white px-5 py-2 rounded-full text-sm font-bold shadow">

<?= $p['categorie_nom']; ?>

</span>

</div>

</div>

<!-- INFOS -->
<div class="p-6">

<h3 class="text-3xl font-bold text-[#234b34] mb-3">
<?= $p['nom']; ?>
</h3>

<p class="text-[#f7b500] font-extrabold text-2xl mb-3">
<?= $p['Prix']; ?> FCFA
</p>

<p class="text-gray-600 mb-2">
Stock :
<span class="font-bold
<?= ($p['Stock'] <= $p['Seuil']) ? 'text-red-600' : 'text-[#234b34]' ?>">
<?= $p['Stock']; ?>
</span>
</p>

<?php if($p['Stock'] <= $p['Seuil']): ?>
    <p class="text-red-600 font-bold animate-pulse">
        ⚠️ Stock faible
    </p>
<?php endif; ?>



<!-- BOUTONS -->
<?php if($role === "Administrateur"): ?>
<div class="flex gap-3">

<button onclick="openProduitModal(
'<?= $p['id']; ?>',
'<?= $p['nom']; ?>',
'<?= $p['Prix']; ?>',
'<?= $p['Stock']; ?>',
'<?= $p['id_categorie']; ?>'
)"
class="bg-[#234b34] text-white px-5 py-3 rounded-full font-semibold">
Modifier
</button>

<form method="POST" action="delete_produit.php">
    <input type="hidden" name="id" value="<?= $p['id']; ?>">
    <button class="bg-red-500 text-white px-5 py-3 rounded-full">
        Supprimer
    </button>
</form>

</div>
<?php else: ?>
<p class="text-gray-400 italic"></p>
<?php endif; ?>

</div>

</div>

<?php endforeach; ?>

</div>

<!-- PAGINATION -->
<div class="flex justify-center items-center gap-3 pb-16 flex-wrap">

<?php if($page > 1): ?>

<a
href="?page=<?= $page - 1 ?>"
class="bg-[#234b34] text-white px-5 py-2 rounded-full hover:bg-[#1b3a29]"
>

Précédent

</a>

<?php endif; ?>

<?php for($i = 1; $i <= $totalpage; $i++): ?>

<a
href="?page=<?= $i ?>"
class="px-4 py-2 rounded-full font-bold <?= ($i == $page) ? 'bg-[#f7b500] text-[#234b34]' : 'bg-white text-[#234b34] border border-gray-300' ?>"
>

<?= $i ?>

</a>

<?php endfor; ?>

<?php if($page < $totalpage): ?>

<a
href="?page=<?= $page + 1 ?>"
class="bg-[#234b34] text-white px-5 py-2 rounded-full hover:bg-[#1b3a29]"
>

Suivant

</a>

<?php endif; ?>

</div>

</div>

<!-- ==================== MODAL AJOUT PRODUIT ==================== -->

<dialog id="modalAdd" class="modal">

<div class="modal-box rounded-[30px]">

<h3 class="font-bold text-3xl text-[#234b34] mb-6">
Ajouter Produit
</h3>

<form
method="POST"
action="traitement_produit.php"
enctype="multipart/form-data"
class="space-y-4"
>

<input
type="text"
name="nom"
placeholder="Nom du produit"
class="input input-bordered w-full"
required
>

<input
type="number"
name="Prix"
placeholder="Prix"
class="input input-bordered w-full"
required
>

<input
type="number"
name="Stock"
placeholder="Stock"
class="input input-bordered w-full"
required
>

<input
type="number"
name="seuil"
placeholder="Seuil"
class="input input-bordered w-full"
required
>

<select
name="id_categorie"
class="select select-bordered w-full"
required
>

<option disabled selected>
Choisir une catégorie
</option>

<?php foreach($categorie as $c): ?>

<option value="<?= $c['id']; ?>">
<?= $c['nom']; ?>
</option>

<?php endforeach; ?>

</select>

<input
type="file"
name="Photo"
class="file-input file-input-bordered w-full"
required
>

<div class="modal-action">

<button
type="submit"
class="bg-[#234b34] text-white px-5 py-2 rounded-full"
>

Ajouter

</button>

<button
type="button"
onclick="document.getElementById('modalAdd').close()"
class="btn"
>

Fermer

</button>

</div>

</form>

</div>

</dialog>

<!-- ==================== MODAL CATEGORIE ==================== -->

<dialog id="modalCategorie" class="modal">

<div class="modal-box rounded-[30px]">

<h3 class="font-bold text-3xl text-[#234b34] mb-6">
Ajouter Catégorie
</h3>

<form
method="POST"
action="traitement_categorie.php"
class="space-y-4"
>

<input
type="text"
name="nom"
placeholder="Nom catégorie"
class="input input-bordered w-full"
required
>

<div class="modal-action">

<button
type="submit"
class="bg-[#234b34] text-white px-5 py-2 rounded-full"
>

Ajouter

</button>

<button
type="button"
onclick="document.getElementById('modalCategorie').close()"
class="btn"
>

Fermer

</button>

</div>

</form>

</div>

</dialog>

<!-- ==================== MODAL MODIFIER ==================== -->

<dialog id="modalProduit" class="modal">

<div class="modal-box rounded-[30px]">

<h3 class="font-bold text-3xl text-[#234b34] mb-6">
Modifier Produit
</h3>

<form
method="POST"
action="modifier_produit.php"
enctype="multipart/form-data"
class="space-y-4"
>

<input type="hidden" name="id" id="edit_id">

<input
type="text"
name="nom"
id="edit_nom"
class="input input-bordered w-full"
required
>

<input
type="number"
name="Prix"
id="edit_prix"
class="input input-bordered w-full"
required
>

<input
type="number"
name="Stock"
id="edit_stock"
class="input input-bordered w-full"
required
>

<select
name="id_categorie"
id="edit_id_categorie"
class="select select-bordered w-full"
required
>

<?php foreach($categorie as $c): ?>

<option value="<?= $c['id']; ?>">
<?= $c['nom']; ?>
</option>

<?php endforeach; ?>

</select>

<input
type="file"
name="Photo"
class="file-input file-input-bordered w-full"
>

<div class="modal-action">

<button
type="submit"
class="bg-[#234b34] text-white px-5 py-2 rounded-full"
>

Modifier

</button>

<button
type="button"
onclick="document.getElementById('modalProduit').close()"
class="btn"
>

Fermer

</button>

</div>

</form>

</div>

</dialog>

</div>

<!-- SIDEBAR -->
<?php include("../compoment/sidebar.php"); ?>

</div>

<script>

function openProduitModal(id, nom, prix, stock, categorie){

document.getElementById("edit_id").value = id;
document.getElementById("edit_nom").value = nom;
document.getElementById("edit_prix").value = prix;
document.getElementById("edit_stock").value = stock;

setTimeout(() => {
    document.getElementById("edit_id_categorie").value = categorie;
}, 0);

document.getElementById("modalProduit").showModal();
}

// ==================== FILTRE ====================

function filtrerProduits(){

let filtreCategorie = document.getElementById("filtrecategorie").value.toLowerCase();

let filtrePrix = document.getElementById("filtreprix").value;

let produits = document.querySelectorAll(".carte-produit");

produits.forEach(function(produit){

let categorie = produit.dataset.categorie.toLowerCase();

let prix = produit.dataset.prix;

let categorieOk = categorie.includes(filtreCategorie);

let prixOk = prix.includes(filtrePrix);

if(categorieOk && prixOk){

produit.style.display = "block";

}else{

produit.style.display = "none";

}

});

}

document.getElementById("filtrecategorie").addEventListener("keyup", filtrerProduits);

document.getElementById("filtreprix").addEventListener("keyup", filtrerProduits);

</script>

</body>
</html>