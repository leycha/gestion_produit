<?php
session_start();
$role = $_SESSION['role'];
$userId = $_SESSION['id'];
require_once("../includes/auth.php");

checkLogin();
checkRole(["Administrateur","Vendeur"]);

include_once("../config.php");

// ================= PAGINATION =================

$page = $_GET['page'] ?? 1;
$page = max(1, (int)$page);

$limit = 5;
$offset = ($page - 1) * $limit;

// ================== REQUETE ==================
$where = " commande.etat = 'cloturée' ";

$params = [];


switch($role){

    case "Administrateur":
        // voit toutes les ventes
        break;


    case "Vendeur":

        $where .= " AND commande.id_vendeur = :vendeur ";
        $params['vendeur'] = $userId;

    break;

    default:

        header("Location: ../index.php");
        exit;

}
$sql = "SELECT
commande.id,
commande.date_creation,
commande.etat,

utilisateurs.Nom,
utilisateurs.Telephone,

factures.numero_facture,

SUM(details_commande.total) AS total_general

FROM commande

JOIN utilisateurs
ON commande.id_utilisateurs = utilisateurs.id

LEFT JOIN factures
ON commande.id = factures.id_commande

JOIN details_commande
ON commande.id = details_commande.id_commande

WHERE $where

GROUP BY 
commande.id,
commande.date_creation,
commande.etat,
utilisateurs.Nom,
utilisateurs.Telephone,
factures.numero_facture
ORDER BY commande.id DESC
LIMIT $limit OFFSET $offset";

$stmt = $PDO->prepare($sql);

$stmt->execute($params);

$ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sqlCount = "SELECT COUNT(DISTINCT commande.id) AS total
FROM commande
WHERE $where";

$stmtCount = $PDO->prepare($sqlCount);
$stmtCount->execute($params);

$row = $stmtCount->fetch(PDO::FETCH_ASSOC);

$totalRows = $row['total'] ?? 0;
$totalPages = ceil($totalRows / $limit);
// ================= DETAILS =================

$sqlDetails = "
SELECT
details_commande.*,
produit.nom

FROM details_commande

JOIN produit
ON details_commande.id_produit = produit.id
";

$stmtDetails = $PDO->prepare($sqlDetails);
$stmtDetails->execute();

$details = $stmtDetails->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">


<title>Ventes & Factures</title>

<script src="https://cdn.tailwindcss.com"></script>

<link
href="https://cdn.jsdelivr.net/npm/daisyui@latest/dist/full.css"
rel="stylesheet"
/>

</head>

<body class="bg-[#f8f8f8]">

<div class="drawer lg:drawer-open">

<input id="my-drawer-4"
type="checkbox"
class="drawer-toggle" />

<!-- CONTENU -->
<div class="drawer-content flex flex-col">

<?php include("../compoment/dashboard.php"); ?>

<div class="p-8">

<!-- HEADER -->

<div class="flex justify-between items-center mb-8">

<h1 class="text-4xl font-extrabold text-[#234b34]">
Ventes & Factures
</h1>

<input
type="text"
id="searchFacture"
placeholder="Rechercher..."
class="input input-bordered w-80"
/>

</div>

<!-- TABLE -->

<div class="overflow-x-auto bg-white rounded-3xl shadow">

<table class="table text-center" style="font-weight: bold">

<thead class="bg-[#234b34] text-white">

<tr style="font-size: 20px;">

<th>Client</th>

<th>Téléphone</th>

<th>Date</th>

<th>Total</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php foreach($ventes as $v): ?>

<tr class="hover:bg-gray-100">


<td>

<?= $v['Nom'] ?>

</td>

<td>

<?= $v['Telephone'] ?>

</td>

<td>

<?= $v['date_creation'] ?>

</td>

<td class="font-bold text-[#f7b500]">

<?= number_format($v['total_general']) ?> FCFA

</td>

<td>

<button
onclick="ouvrirFacture(<?= $v['id'] ?>)"
class="bg-[#234b34] text-white px-5 py-2 rounded-full"
>

Voir facture

</button>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>
<!-- PAGINATION -->

<div class="flex justify-center gap-3 mt-6">

<?php if($page > 1): ?>
<a class="btn" href="?page=<?= $page-1 ?>">← Précédent</a>
<?php endif; ?>

<?php for($i = 1; $i <= $totalPages; $i++): ?>

<a href="?page=<?= $i ?>"
class="btn <?= $i == $page ? 'bg-[#234b34] text-white' : '' ?>">
<?= $i ?>
</a>

<?php endfor; ?>

<?php if($page < $totalPages): ?>
<a class="btn bg-[#234b34] text-white" href="?page=<?= $page+1 ?>">Suivant →</a>
<?php endif; ?>

</div>

</div>

</div>

<!-- MODAL FACTURE -->

<dialog id="modalFacture" class="modal">

<div class="modal-box max-w-4xl rounded-[35px]">

<h2 class="text-4xl font-extrabold text-[#234b34] mb-6">
FACTURE
</h2>

<div class="space-y-2 mb-6">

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

<div id="factureProduits"
class="space-y-3"></div>

<!-- TOTAL -->

<div class="text-right mt-6">

<h2 class="text-3xl font-bold text-[#234b34]">

Total :
<span id="factureTotal"></span>

</h2>

</div>

<!-- BUTTONS -->

<div class="flex gap-4 mt-8">

<button
onclick="window.print()"
class="flex-1 bg-[#234b34] text-white py-3 rounded-full font-bold"
>

Imprimer

</button>

<button
onclick="document.getElementById('modalFacture').close()"
class="flex-1 bg-gray-300 py-3 rounded-full font-bold"
>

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

const ventes = <?= json_encode($ventes); ?>;

const details = <?= json_encode($details); ?>;

// ================= FACTURE =================

function ouvrirFacture(id){

let vente = ventes.find(v => v.id == id);

if(!vente){
    alert("Facture introuvable");
    return;
}

let produits =
details.filter(d => d.id_commande == id);

/* INFOS */

document.getElementById("factureClient").innerText =
vente.Nom;

document.getElementById("factureTelephone").innerText =
vente.Telephone;

document.getElementById("factureDate").innerText =
vente.date_creation;

/* PRODUITS */

let html = "";

let totalGeneral = 0;

produits.forEach(p => {

let total = parseFloat(p.total);

totalGeneral += total;

html += `

<div class="border rounded-2xl p-4 bg-gray-50">

<div class="flex justify-between">

<div>

 <p class="font-bold text-[#234b34]">
Produits : ${p.nom}
</p>

<p>
Quantité : ${p.quantite}
</p>

</div>

<div class="text-right">

<p>
${p.prix} FCFA
</p>

<p class="font-bold text-[#234b34]">
${total} FCFA
</p>

</div>

</div>

</div>

`;

});

document.getElementById("factureProduits").innerHTML =
html;

document.getElementById("factureTotal").innerText =
totalGeneral + " FCFA";

/* OPEN MODAL */

document.getElementById("modalFacture").showModal();

}

// ================= RECHERCHE =================

document.getElementById("searchFacture")
.addEventListener("keyup", function(){

let value = this.value.toLowerCase();

document.querySelectorAll("tbody tr")
.forEach(row => {

row.style.display =
row.innerText.toLowerCase().includes(value)
? ""
: "none";

});

});

</script>

</body>
</html>