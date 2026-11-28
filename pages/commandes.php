<?php
session_start();

require_once("../includes/auth.php");

checkLogin();
checkRole(['Administrateur', 'Vendeur']);

include_once("../config.php");
// ================= CLIENTS =================
$sqlClient = "SELECT * FROM utilisateurs WHERE Role='client'";
$stmtClient = $PDO->prepare($sqlClient);
$stmtClient->execute();
$clients = $stmtClient->fetchAll(PDO::FETCH_ASSOC);

// ================= PRODUITS =================
$sqlProduit = "SELECT * FROM produit";
$stmtProduit = $PDO->prepare($sqlProduit);
$stmtProduit->execute();
$produits = $stmtProduit->fetchAll(PDO::FETCH_ASSOC);

// ================= FILTRE + PAGINATION =================

$etatFilter = isset($_GET['etat']) ? $_GET['etat'] : '';

$limit = 6;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page <= 0) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

/* IMPORTANT */
$where = " WHERE 1=1 ";
$params = [];

/* FILTRE ROLE VENDEUR */
if ($_SESSION['role'] == 'Vendeur') {
    $where .= " AND commande.id_vendeur = ? ";
    $params[] = $_SESSION['id'];
}

/* FILTRE ETAT */
if (!empty($etatFilter)) {
    $where .= " AND commande.etat = ? ";
    $params[] = $etatFilter;
}

// TOTAL COMMANDES
$sqlTotal = "SELECT COUNT(*) as total FROM commande $where";

$stmtTotal = $PDO->prepare($sqlTotal);

$stmtTotal->execute($params);

$totalCommandes = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];

$totalPages = ceil($totalCommandes / $limit);

// COMMANDES PAGINÉES
$sqlCommande = "SELECT 
commande.*,
utilisateurs.Nom AS nom_client,
utilisateurs.Telephone,
utilisateurs.Adresse,
utilisateurs.photo AS photo_client,
commande.date_creation,
commande.etat

FROM commande

INNER JOIN utilisateurs 
ON commande.id_utilisateurs = utilisateurs.id

$where

ORDER BY commande.id DESC

LIMIT $limit OFFSET $offset
";

$stmtCommande = $PDO->prepare($sqlCommande);

$stmtCommande->execute($params);

$commandes = $stmtCommande->fetchAll(PDO::FETCH_ASSOC);

// ================= DETAILS COMMANDES =================
$sqlAllDetails = "SELECT details_commande.id,
details_commande.id_commande,
details_commande.id_produit,
details_commande.prix,
details_commande.quantite,
produit.nom,
produit.photo,
details_commande.total
FROM details_commande
JOIN produit ON details_commande.id_produit = produit.id
";
$stmtAllDetails = $PDO->prepare($sqlAllDetails);
$stmtAllDetails->execute();
$allDetails = $stmtAllDetails->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Commandes</title>

<script src="https://cdn.tailwindcss.com"></script>

<link
href="https://cdn.jsdelivr.net/npm/daisyui@latest/dist/full.css"
rel="stylesheet"/>

</head>

<body class="bg-[#f8f8f8]">
    <?php if(isset($_SESSION["tel"])): ?>
    <div class="bg-red-100 text-red-700 p-4 rounded-2xl mb-5 text-sm">
        <?= $_SESSION["tel"]; ?>
    </div>
    <?php unset($_SESSION["tel"]); ?>
<?php endif; ?>

<?php if(isset($_SESSION["error"])): ?>
<div class="bg-red-100 text-red-700 p-4 rounded-xl mb-4">
    <?= $_SESSION["error"]; ?>
</div>
<?php unset($_SESSION["error"]); ?>
<?php endif; ?>

<div class="drawer lg:drawer-open">

<input id="my-drawer-4" type="checkbox" class="drawer-toggle" />

<!-- CONTENU -->
<div class="drawer-content flex flex-col">

<?php include("../compoment/dashboard.php"); ?>

<div class="flex-1 min-h-screen">

<!-- HEADER -->
<div class="bg-white px-4 py-4 flex justify-between items-center shadow-sm border-b border-gray-100">

<div>

<h1 class="text-2xl font-extrabold text-gray-500">
Gérer les Commandes
</h1>

</div>

<button
onclick="document.getElementById('modalCommande').showModal()"
class="bg-[#f7b500] hover:bg-yellow-500 text-[#234b34] px-6 py-3  font-bold shadow-lg transition"
>
+ Commander

</button>

</div>
<!-- FILTRE -->
 <h2 style="margin-left:30px; font-weight: bold; color: #e6cc3e; font-size: 25px; margin-top: 20px;"
 >FILTRAGE PAR ETAT</h2>
<div class="flex gap-3 p-8 pb-0">
    <a href="commandes.php"
       class="px-5 py-2 rounded-full font-bold
       <?= empty($etatFilter) ? 'bg-[#234b34] text-white' : 'bg-gray-200' ?>">
        Toutes
    </a>

    <a href="?etat=en-cours"
       class="px-5 py-2 rounded-full font-bold
       <?= $etatFilter == 'en-cours' ? 'bg-yellow-400 text-black' : 'bg-gray-200' ?>">
        En cours
    </a>

    <a href="?etat=cloturée"
       class="px-5 py-2 rounded-full font-bold
       <?= $etatFilter == 'cloturée' ? 'bg-green-500 text-white' : 'bg-gray-200' ?>">
        Clôturées
    </a>

    <a href="?etat=annulée"
       class="px-5 py-2 rounded-full font-bold
       <?= $etatFilter == 'annulée' ? 'bg-red-500 text-white' : 'bg-gray-200' ?>">
        Annulées
    </a>

</div>
<!-- LISTE COMMANDES -->
<div class="p-8">

<div class="overflow-x-auto bg-white rounded-3xl shadow">

<table class="table text-center">
<thead class="bg-[#234b34] text-white" style="font-size: 20px;">
<tr>
<th>Client</th>
<th>Date</th>
<th>État</th>
<th>Action</th>
</tr>
</thead>

<tbody style="font-weight: bold;">

<?php foreach($commandes as $c): ?>
<tr onclick="ouvrirDetails(<?= $c['id'] ?>)" class="cursor-pointer hover:bg-gray-100">

    <!-- CLIENT -->
    <td><?= $c['nom_client'] ?></td>

    <!-- DATE -->
    <td><?= $c['date_creation'] ?></td>

    <!-- ETAT -->
    <td>
        <span class="px-3 py-1 rounded-full font-bold text-sm
        <?= 
        $c['etat'] == 'en-cours' ? 'bg-yellow-300 text-yellow-800' : 
        ($c['etat'] == 'cloturée' ? 'bg-green-300 text-green-800' : 
        'bg-red-300 text-red-800')
        ?>">
        <?= $c['etat'] ?>
        </span>
    </td>

    <!-- ACTION -->
    <td class="flex gap-2 justify-center">

    <?php if($c['etat'] == 'en-cours'): ?>

        <button class="bg-[#234b34] text-white px-4 py-2 rounded-full"
            onclick="event.stopPropagation(); openEditModal(<?= $c['id'] ?>)">
            Modifier
        </button>

        <form method="POST" action="delete_commande.php" onsubmit="event.stopPropagation();">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">

            <button class="bg-[#f7b500] text-[#234b34] px-4 py-2 rounded-full">
                Supprimer
            </button>
        </form>

    <?php elseif ($c['etat'] == 'annulée'): ?>

        <form method="POST" action="delete_commande.php">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">

            <button class="bg-[#f7b500] text-black px-4 py-2 rounded-full">
                Supprimer
            </button>
        </form>

    <?php elseif ($c['etat'] == 'cloturée'): ?>
        <span>Aucune action</span>
    <?php endif; ?>

    </td>

</tr>
<?php endforeach; ?>
</tbody>
</table>
<!-- PAGINATION -->
<div class="flex justify-center items-center gap-2 py-6">

<?php if($page > 1): ?>

<a
href="?page=<?= $page - 1 ?>&etat=<?= $etatFilter ?>"
class="px-4 py-2 bg-gray-200 rounded-full font-bold">
Précédent
</a>

<?php endif; ?>

<?php for($i = 1; $i <= $totalPages; $i++): ?>

<a
href="?page=<?= $i ?>&etat=<?= $etatFilter ?>"
class="px-4 py-2 rounded-full font-bold
<?= $i == $page
? 'bg-[#234b34] text-white'
: 'bg-gray-200 text-black'
?>">
<?= $i ?>
</a>

<?php endfor; ?>

<?php if($page < $totalPages): ?>

<a
href="?page=<?= $page + 1 ?>&etat=<?= $etatFilter ?>"
class="px-4 py-2 bg-gray-200 rounded-full font-bold">
Suivant
</a>

<?php endif; ?>

</div>
</div>

</div>

</div>

<!-- ================= MODAL COMMANDE ================= -->

<dialog id="modalCommande" class="modal">

<div class="modal-box max-w-5xl rounded-[35px]">

<h2 class="text-4xl font-extrabold text-[#234b34] mb-10">
Nouvelle Commande
</h2>

<form
method="POST"
action="traitement_commande.php"
class="space-y-10"
>

<div>

<h3 class="text-2xl font-bold text-[#234b34] mb-5">
Informations Client
</h3>

<!-- RECHERCHER CLIENT -->
<input
type="text"
id="searchClient"
placeholder="Rechercher client avec son téléphone"
class="input input-bordered w-full mb-3"/>

<!-- RESULT / SELECT -->
<div id="resultClient"></div>

<!-- FORM CREATE CLIENT -->
<div id="createClientForm" class="hidden grid md:grid-cols-2 gap-5 mt-4">

<input
type="text"
name="Nom"
placeholder="Nom du nouveau client"
class="input input-bordered w-full"
/>

<input
type="text"
name="Adresse"
placeholder="Adresse"
class="input input-bordered w-full"
/>

<input
type="tel"
name="Telephone"
placeholder="Téléphone"
class="input input-bordered w-full"
/>

</div>

</div>

<!-- ================= PRODUITS ================= -->

<div>

<h3 class="text-2xl font-bold text-[#234b34] mb-5">
Choisir produits
</h3>

<div id="zoneProduits" class="space-y-5">

<div class="grid md:grid-cols-4 gap-4 produit-item">

<select
name="produit[]"
class="select select-bordered produit-select"
required
>

<option value="">
Choisir produit
</option>

<?php foreach($produits as $p): ?>

<option
value="<?= $p['id']; ?>"
data-prix="<?= $p['Prix']; ?>"
>
<?= $p['nom']; ?>
</option>

<?php endforeach; ?>

</select>

<input
type="number"
name="prix[]"
placeholder="Prix"
class="input input-bordered prix-input"
readonly
>

<input
type="number"
name="quantite[]"
placeholder="Quantité"
class="input input-bordered quantite-input"
required
>

<input
type="number"
name="total[]"
placeholder="Total"
class="input input-bordered total-input"
readonly
>

</div>

</div>

<button
type="button"
onclick="ajouterProduit()"
class="bg-[#234b34] text-white px-5 py-3 rounded-full mt-5">
+ Ajouter un produit

</button>

</div>

<!-- ================= TOTAL GENERAL ================= -->

<div class="bg-[#f8f8f8] rounded-3xl p-6">

<div class="flex justify-between items-center">

<h3 class="text-2xl font-bold text-[#234b34]">
Total Commande
</h3>

<p
id="grandTotal"
class="text-3xl font-extrabold text-[#f7b500]">
0 FCFA
</p>

</div>

</div>

<!-- ================= BOUTONS ================= -->

<div class="flex gap-4">

<button
type="submit"
class="flex-1 bg-[#f7b500] hover:bg-yellow-500 text-[#234b34] py-4 rounded-full font-bold transition"
>

Enregistrer Commande

</button>

<button
type="button"
onclick="modalCommande.close()"
class="flex-1 bg-gray-200 py-4 rounded-full font-bold"
>

Annuler

</button>

</div>

</form>

</div>

</dialog>
<!-- POPUP Modifier Commande -->
<dialog id="modalModifier" class="modal">

<div class="modal-box max-w-6xl rounded-[35px]">

<h2 class="text-4xl font-extrabold text-[#234b34] mb-5">
Modifier la Commande
</h2>
<form method="POST" action="modifier_commande.php" class="space-y-8">

    <input type="hidden" name="id" id="commandeId">
    <input type="hidden" name="etat" id="etatCommande">

    <!-- CLIENT -->
    <h3 class="text-2xl font-bold text-[#234b34] mb-5">
        Informations du client
    </h3>

    <div class="grid md:grid-cols-3 gap-4 mb-8">

        <input type="text" name="NomClient" id="clientNomEdit"
            class="input input-bordered w-full">

        <input type="text" name="TelephoneClient" id="clientTelephoneEdit"
            class="input input-bordered w-full">

        <input type="text" name="AdresseClient" id="clientAdresseEdit"
            class="input input-bordered w-full">

    </div>

    <!-- PRODUITS -->
    <h3 class="text-2xl font-bold text-[#234b34] mb-5">
        Produits commandés
    </h3>

    <div id="detailsCommande" class="space-y-4"></div>

    <button type="button"
        onclick="ajouterProduitModifier()"
        class="bg-[#234b34] text-white px-5 py-3 rounded-full mt-5">
        + Ajouter un produit
    </button>

    <!-- TOTAL -->
    <div class="bg-[#f8f8f8] rounded-3xl p-6 mt-6">
        <div class="flex justify-between items-center">
            <h3 class="text-2xl font-bold text-[#234b34]">
                Total Commande
            </h3>

            <p id="grandTotalModifier"
                class="text-3xl font-extrabold text-[#f7b500]">
                0 FCFA
            </p>
        </div>
    </div>

    <!-- BUTTONS -->
    <div class="flex gap-4 mt-6">

        <button type="submit"
            class="flex-1 bg-[#f7b500] text-[#234b34] py-4 rounded-full font-bold">
            Modifier
        </button>

        <button type="button"
            onclick="document.getElementById('modalModifier').close()"
            class="flex-1 bg-gray-200 py-4 rounded-full font-bold">
            Annuler
        </button>

    </div>

</form>
</div>

</dialog>

<!-- MODAL DETAILS -->
 <dialog id="modalDetails" class="modal">
<div class="modal-box max-w-5xl rounded-[30px]" style="width:30%">

    <h2 class="text-3xl font-bold text-[#234b34] mb-6">
        Détails de la commande
    </h2>

    <!-- CLIENT -->
 
          <img id="detailPhotoClient"
         style="width: 30%; height: 150px;; margin-left: 120px;"> <br>
    <div class="flex items-center gap-4 mb-6"  style="margin-left: 50px;">
        <div> 
            <div class="flex items-center gap-2">
                <span class="font-bold text-xl">Nom :</span>
                <span class=" text-xl" id="detailNomClient"></span>
            </div>

            <div class="flex items-center gap-2">
                <span class="font-bold text-xl">Téléphone :</span>
                <span class=" text-xl" id="detailTelephone"></span>
            </div>
        </div>

    </div>

    <!-- PRODUITS -->
    <div id="detailProduits" style="margin-left:40px;"></div>

    <!-- BOUTONS -->
    <div class="flex gap-3 mt-6">

        <button id="btnValider"
            class="flex-1 bg-green-600 text-white py-3 rounded-full font-bold hidden">
            Valider
        </button>

        <button id="btnAnnuler"
            class="flex-1 bg-red-500 text-white py-3 rounded-full font-bold hidden">
            Annuler
        </button>

        <button id="btnFacture"
            class="flex-1 bg-[#234b34] text-white py-3 rounded-full font-bold hidden">
            Générer facture
        </button>

        <button onclick="document.getElementById('modalDetails').close()"
            class="flex-1 bg-gray-200 py-3 rounded-full font-bold">
            Fermer
        </button>

    </div>

</div>
</dialog>
<!-- MODAL FACTURE -->
<dialog id="modalFacture" class="modal">

<div class="modal-box max-w-4xl rounded-[30px]">

    <h2 class="text-4xl font-extrabold text-[#234b34] mb-6">
        Facture
    </h2>

    <!-- INFOS CLIENT -->
    <div class="mb-6 space-y-2">

        <p>
            <span class="font-bold">Client :</span>
            <span id="factureClient"></span>
        </p>

        <p>
            <span class="font-bold">Téléphone :</span>
            <span id="factureTelephone"></span>
        </p>

        <p>
            <span class="font-bold">Date :</span>
            <span id="factureDate"></span>
        </p>

    </div>

    <!-- PRODUITS -->
    <div id="factureProduits" class="space-y-3"></div>

    <!-- TOTAL -->
    <div class="mt-6 text-right">

        <h2 class="text-3xl font-bold text-[#234b34]">
            Total :
            <span id="factureTotal"></span>
        </h2>

    </div>

    <!-- BOUTONS -->
    <div class="flex gap-4 mt-8">

        <button
            onclick="window.print()"
            class="flex-1 bg-[#234b34] text-white py-3 rounded-full font-bold">
            Imprimer
        </button>

        <button
            onclick="document.getElementById('modalFacture').close()"
            class="flex-1 bg-gray-300 py-3 rounded-full font-bold">
            Fermer
        </button>

    </div>

</div>

</dialog>

</div>

<!-- SIDEBAR -->
<?php include("../compoment/sidebar.php"); ?>

</div>
<script>

const clients = <?= json_encode($clients); ?>;
const commandes = <?= json_encode($commandes); ?>;
const allDetails = <?= json_encode($allDetails); ?>;


/* =====================================================
================= RECHERCHE CLIENT =====================
===================================================== */

const searchClient = document.getElementById("searchClient");

if(searchClient){

searchClient.addEventListener("input", function(){

let value = this.value.trim();

let result = document.getElementById("resultClient");

result.innerHTML = "";

if(value === ""){

document.getElementById("createClientForm")
.classList.add("hidden");

return;

}

let found = clients.filter(client =>
client.Telephone.includes(value)
);

if(found.length > 0){

found.forEach(client => {

result.innerHTML += `
<label class="flex items-center gap-3 bg-gray-100 p-3 rounded-xl mb-2 cursor-pointer">

<input
type="radio"
name="id_client"
value="${client.id}"
class="radio radio-warning"
>

<div>
<p class="font-bold">${client.Nom}</p>
<p>${client.Telephone}</p>
</div>

</label>
`;

});

document.getElementById("createClientForm")
.classList.add("hidden");

}else{

result.innerHTML = `
<p class="text-red-500 mb-3">
Aucun client trouvé, Veuillez créer un nouveau client
</p>
`;

document.getElementById("createClientForm")
.classList.remove("hidden");

}

});

}


/* =====================================================
================= AJOUT COMMANDE =======================
===================================================== */

function ajouterProduit(){

let zone = document.getElementById("zoneProduits");

let item = document.querySelector("#zoneProduits .produit-item");

let clone = item.cloneNode(true);

clone.querySelector(".produit-select").value = "";
clone.querySelector(".prix-input").value = "";
clone.querySelector(".quantite-input").value = "";
clone.querySelector(".total-input").value = "";

zone.appendChild(clone);

ajouterEvents();

}

function ajouterEvents(){

document.querySelectorAll("#zoneProduits .produit-item")
.forEach(item => {

let select = item.querySelector(".produit-select");

let prixInput = item.querySelector(".prix-input");

let quantiteInput = item.querySelector(".quantite-input");

let totalInput = item.querySelector(".total-input");

function calculer(){

let prix = parseFloat(prixInput.value) || 0;

let qte = parseFloat(quantiteInput.value) || 0;

totalInput.value = prix * qte;

calculGrandTotal();

}

select.onchange = function(){

prixInput.value =
select.options[select.selectedIndex]?.dataset.prix || 0;

calculer();

};

prixInput.oninput = calculer;

quantiteInput.oninput = calculer;

});

}

function calculGrandTotal(){

let total = 0;

document.querySelectorAll("#zoneProduits .total-input")
.forEach(input => {

total += parseFloat(input.value) || 0;

});

document.getElementById("grandTotal").innerText =
total + " FCFA";

}

ajouterEvents();


/* =====================================================
================= MODIFIER COMMANDE ====================
===================================================== */

function openEditModal(id){

let commande =
commandes.find(c => Number(c.id) === Number(id));

if(!commande){

alert("Commande introuvable");
return;

}

let details =
allDetails.filter(d => Number(d.id_commande) === Number(id));

/* CLIENT */

let client =
clients.find(c => Number(c.id) === Number(commande.id_utilisateurs));

document.getElementById("clientNomEdit").value =
client ? client.Nom : "";

document.getElementById("clientTelephoneEdit").value =
client ? client.Telephone : "";

document.getElementById("clientAdresseEdit").value =
client ? client.Adresse : "";

/* HIDDEN */

document.getElementById("commandeId").value = id;

document.getElementById("etatCommande").value =
commande.etat;

/* DETAILS */

let zone = document.getElementById("detailsCommande");

zone.innerHTML = "";


/* PRODUITS EXISTANTS */

details.forEach(d => {

zone.innerHTML += `

<div class="grid md:grid-cols-5 gap-4 detail-item bg-gray-100 p-4 rounded-2xl">

<input
type="hidden"
name="detail_id[]"
value="${d.id}"
>

<select
name="produit[]"
class="select select-bordered produit-edit"
>

<?php foreach($produits as $p): ?>

<option
value="<?= $p['id']; ?>"
data-prix="<?= $p['Prix']; ?>"
${Number(d.id_produit) === Number(<?= $p['id']; ?>)
? 'selected'
: ''}
>

<?= $p['nom']; ?>

</option>

<?php endforeach; ?>

</select>

<input
type="number"
name="prix[]"
value="${d.prix}"
class="input input-bordered prix-modifier"
>

<input
type="number"
name="quantite[]"
value="${d.quantite}"
class="input input-bordered quantite-modifier"
>

<input
type="number"
readonly
value="${d.total}"
class="input input-bordered ligne-total"
>

</div>

`;

});

ajouterEventsModifier();

calculGrandTotalModifier();

document.getElementById("modalModifier").showModal();

}


/* =====================================================
================= EVENTS MODIFIER ======================
===================================================== */

function ajouterEventsModifier(){

document.querySelectorAll("#detailsCommande .detail-item")
.forEach(item => {

let select =
item.querySelector(".produit-edit")
||
item.querySelector(".produit-new");

let prixInput =
item.querySelector(".prix-modifier");

let qteInput =
item.querySelector(".quantite-modifier");

let totalInput =
item.querySelector(".ligne-total");

function calculer(){

let prix = parseFloat(prixInput.value) || 0;

let qte = parseFloat(qteInput.value) || 0;

totalInput.value = prix * qte;

calculGrandTotalModifier();

}

/* CHANGER PRODUIT */

if(select){

select.onchange = function(){

prixInput.value =
select.options[select.selectedIndex]?.dataset.prix || 0;

calculer();

};

}

prixInput.oninput = calculer;

qteInput.oninput = calculer;

});

}


/* =====================================================
================= TOTAL MODIFIER =======================
===================================================== */

function calculGrandTotalModifier(){

let total = 0;

document.querySelectorAll("#detailsCommande .ligne-total")
.forEach(input => {

total += parseFloat(input.value) || 0;

});

document.getElementById("grandTotalModifier").innerText =
total + " FCFA";

}


/* =====================================================
================= AJOUT PRODUIT MODIFIER ===============
===================================================== */

function ajouterProduitModifier(){

let zone = document.getElementById("detailsCommande");

zone.innerHTML += `

<div class="grid md:grid-cols-5 gap-4 detail-item bg-gray-100 p-4 rounded-2xl">

<select
name="produit_new[]"
class="select select-bordered produit-new"
>

<option value="">
Choisir produit
</option>

<?php foreach($produits as $p): ?>

<option
value="<?= $p['id']; ?>"
data-prix="<?= $p['Prix']; ?>"
>

<?= $p['nom']; ?>

</option>

<?php endforeach; ?>

</select>

<input
type="number"
name="prix_new[]"
placeholder="Prix"
class="input input-bordered prix-modifier"
>

<input
type="number"
name="quantite_new[]"
placeholder="Quantité"
class="input input-bordered quantite-modifier"
>

<input
type="number"
readonly
placeholder="Total"
class="input input-bordered ligne-total"
>

</div>

`;

ajouterEventsModifier();

}
// MODAL DETAILS 
function ouvrirDetails(id){

let commande = commandes.find(c => c.id == id);
let details = allDetails.filter(d => d.id_commande == id);

if(!commande){
    alert("Commande introuvable");
    return;
}

/* CLIENT */
document.getElementById("detailPhotoClient").src =
commande.photo_client
? "../photos/" + commande.photo_client
: "../photos/default.png";

document.getElementById("detailNomClient").innerText = commande.nom_client;
document.getElementById("detailTelephone").innerText = commande.Telephone;

/* PRODUITS */
let html = "";
let total = 0;

details.forEach(d => {
    total += parseFloat(d.total) || 0;

    html += `
    <div class="p-4 border rounded-2xl shadow bg-white space-y-1">
        <p><span class="font-bold text-[#234b34]">Produit :</span> ${d.nom}</p>
        <p><span class="font-bold text-[#234b34]">Quantité :</span> ${d.quantite}</p>
        <p><span class="font-bold text-[#234b34]">Prix :</span> ${d.prix} FCFA</p>
        <p><span class="font-bold text-[#234b34]">Total :</span> ${d.total} FCFA</p>
    </div>
    `;
});

html += `
<div class="mt-6 p-4 bg-[#f8f8f8] rounded-2xl text-right">
    <span class="text-xl font-bold text-[#234b34]">
        Total Général : ${total} FCFA
    </span>
</div>
`;

document.getElementById("detailProduits").innerHTML = html;

/* BOUTONS (UNE SEULE LOGIQUE PROPRE) */
const btnValider = document.getElementById("btnValider");
const btnAnnuler = document.getElementById("btnAnnuler");
const btnFacture = document.getElementById("btnFacture");

btnValider.classList.add("hidden");
btnAnnuler.classList.add("hidden");
btnFacture.classList.add("hidden");

if(commande.etat === "en-cours"){
    btnValider.classList.remove("hidden");
    btnAnnuler.classList.remove("hidden");
}


/* ACTIONS */
btnValider.onclick = function () {
   
        fetch("valider_commande.php?id=" + id)
        .then(() => {
            commande.etat = "cloturée";
            ouvrirDetails(id);
        });
    
};

btnAnnuler.onclick = function () {
        fetch("annuler_commande.php?id=" + id)
        .then(() => {
            commande.etat = "annulée";
            document.getElementById("modalDetails").close();
            location.reload();
        });
    
};

btnFacture.onclick = function () {
    ouvrirFacture(id);
};

document.getElementById("modalDetails").showModal();
}

// MODAL FACTURE
function ouvrirFacture(id){

let commande = commandes.find(c => c.id == id);

let details = allDetails.filter(d => d.id_commande == id);

if(!commande){
    alert("Commande introuvable");
    return;
}

/* CLIENT */

document.getElementById("factureClient").innerText =
commande.nom_client;

document.getElementById("factureTelephone").innerText =
commande.Telephone;

document.getElementById("factureDate").innerText =
commande.date_creation;

/* PRODUITS */

let html = "";

let totalGeneral = 0;

details.forEach(d => {

let total = parseFloat(d.total) || 0;

totalGeneral += total;

html += `

<div class="border rounded-2xl p-4 bg-gray-50">

    <div class="flex justify-between">

        <div>
            <p class="font-bold">${d.nom}</p>
            <p>Quantité : ${d.quantite}</p>
        </div>

        <div class="text-right">
            <p>${d.prix} FCFA</p>
            <p class="font-bold text-[#234b34]">
                ${total} FCFA
            </p>
        </div>

    </div>

</div>

`;

});

document.getElementById("factureProduits").innerHTML = html;

document.getElementById("factureTotal").innerText =
totalGeneral + " FCFA";

/* OUVRIR MODAL */

document.getElementById("modalFacture").showModal();

}


</script>
</body>
</html