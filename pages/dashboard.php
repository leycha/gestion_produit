<?php
session_start();
$role = $_SESSION['role'];
require_once("../includes/auth.php");

checkLogin();
checkRole(["Administrateur", "Vendeur"]);

include_once("../config.php");
/*
====================================================
FILTRE PAR DATE
====================================================
*/

$date_debut = $_GET['date_debut'] ?? '';
$date_fin   = $_GET['date_fin'] ?? '';

$filtre = "";
$params = [];

if (!empty($date_debut) && !empty($date_fin)) {
    $filtre = " WHERE DATE(commande.date_creation) BETWEEN ? AND ? ";
    $params = [$date_debut, $date_fin];
}

/*
====================================================
PAGINATION (2 TABLEAUX PAR PAGE)
====================================================
*/

$page = $_GET['page'] ?? 1;
$page = max(1, (int)$page);

$tables = [
    "dernieres",
    "top_commandes",
    "vendeurs",
    "produits",
    "clients",
    "ruptures"
];

$perPage = 2;
$totalPages = ceil(count($tables) / $perPage);

$start = ($page - 1) * $perPage;
$tablesToShow = array_slice($tables, $start, $perPage);

/*
====================================================
TOTAL COMMANDES
====================================================
*/

$sqlTotal = "SELECT COUNT(*) AS total_commandes FROM commande";

if (!empty($date_debut) && !empty($date_fin)) {
    $sqlTotal .= " WHERE DATE(date_creation) BETWEEN ? AND ? ";
}

$stmtTotal = $PDO->prepare($sqlTotal);
$stmtTotal->execute(!empty($params) ? $params : []);

$totalCommandes = $stmtTotal->fetch(PDO::FETCH_ASSOC);

/*
====================================================
DERNIERES COMMANDES
====================================================
*/

$sqlDernieres = "
SELECT
commande.id,
commande.date_creation,
SUM(details_commande.total) AS montant_total,
utilisateurs.Nom AS client

FROM commande

INNER JOIN utilisateurs
ON commande.id_utilisateurs = utilisateurs.id

INNER JOIN details_commande
ON commande.id = details_commande.id_commande

$filtre

GROUP BY commande.id

ORDER BY commande.date_creation DESC

LIMIT 10
";

$stmtDernieres = $PDO->prepare($sqlDernieres);
$stmtDernieres->execute(!empty($params) ? $params : []);
$dernieresCommandes = $stmtDernieres->fetchAll(PDO::FETCH_ASSOC);

/*
====================================================
TOP COMMANDES
====================================================
*/

$sqlTopCommandes = "
SELECT
commande.id,
utilisateurs.Nom AS client,
SUM(details_commande.total) AS montant_total

FROM commande

INNER JOIN utilisateurs
ON commande.id_utilisateurs = utilisateurs.id

INNER JOIN details_commande
ON commande.id = details_commande.id_commande

$filtre

GROUP BY commande.id

ORDER BY montant_total DESC

LIMIT 10
";

$stmtTop = $PDO->prepare($sqlTopCommandes);
$stmtTop->execute(!empty($params) ? $params : []);
$topCommandes = $stmtTop->fetchAll(PDO::FETCH_ASSOC);

/*
====================================================
TOTAL VENTES
====================================================
*/

$filtreVente = "";

if (!empty($date_debut) && !empty($date_fin)) {
    $filtreVente = " WHERE DATE(commande.date_creation) BETWEEN ? AND ? ";
}

$sqlVente = "
SELECT SUM(details_commande.total) AS total_vente
FROM details_commande
INNER JOIN commande
ON details_commande.id_commande = commande.id
$filtreVente
";

$stmtVente = $PDO->prepare($sqlVente);
$stmtVente->execute(!empty($params) ? $params : []);

$vente = $stmtVente->fetch(PDO::FETCH_ASSOC);
$totalVente = $vente['total_vente'] ?? 0;

/*
====================================================
TOP CLIENTS
====================================================
*/

$sqlClients = "
SELECT
utilisateurs.Nom,
COUNT(commande.id) AS nb_commandes,
SUM(details_commande.total) AS total_achat

FROM utilisateurs

INNER JOIN commande
ON commande.id_utilisateurs = utilisateurs.id

INNER JOIN details_commande
ON details_commande.id_commande = commande.id

$filtre

GROUP BY utilisateurs.id

ORDER BY total_achat DESC

LIMIT 10
";

$stmtClients = $PDO->prepare($sqlClients);
$stmtClients->execute(!empty($params) ? $params : []);
$clients = $stmtClients->fetchAll(PDO::FETCH_ASSOC);

/*
====================================================
TOP PRODUITS
====================================================
*/

$sqlProduits = "
SELECT
produit.nom,
SUM(details_commande.quantite) AS total_quantite

FROM details_commande

INNER JOIN produit
ON produit.id = details_commande.id_produit

INNER JOIN commande
ON commande.id = details_commande.id_commande

$filtre

GROUP BY produit.id

ORDER BY total_quantite DESC

LIMIT 10
";

$stmtProduits = $PDO->prepare($sqlProduits);
$stmtProduits->execute(!empty($params) ? $params : []);
$produits = $stmtProduits->fetchAll(PDO::FETCH_ASSOC);

/*
====================================================
RUPTURE STOCK
====================================================
*/

$sqlRuptures = "
SELECT nom, stock
FROM produit
WHERE stock <= 5
ORDER BY stock ASC
LIMIT 10
";

$stmtRuptures = $PDO->prepare($sqlRuptures);
$stmtRuptures->execute();
$ruptures = $stmtRuptures->fetchAll(PDO::FETCH_ASSOC);

/*
====================================================
TOP VENDEURS
====================================================
*/

$sqlVendeurs = "
SELECT
utilisateurs.Nom,
COUNT(commande.id) AS nb_commandes,
SUM(details_commande.total) AS total_vente

FROM utilisateurs

INNER JOIN commande
ON commande.id_utilisateurs = utilisateurs.id

INNER JOIN details_commande
ON details_commande.id_commande = commande.id

WHERE utilisateurs.Role = 'vendeur'

$filtre

GROUP BY utilisateurs.id

ORDER BY total_vente DESC

LIMIT 10
";

$stmtVendeurs = $PDO->prepare($sqlVendeurs);
$stmtVendeurs->execute(!empty($params) ? $params : []);
$vendeurs = $stmtVendeurs->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/daisyui@latest/dist/full.css" rel="stylesheet"/>
</head>

<body class="bg-[#f8f8f8]">

<div class="drawer lg:drawer-open">

<input id="my-drawer-4" type="checkbox" class="drawer-toggle"/>

<!-- CONTENT -->
<div class="drawer-content flex flex-col">

<?php include("../compoment/dashboard.php"); ?>

<div class="p-6">

<!-- HEADER -->
<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">

<div>
<h1 class="text-4xl font-bold text-[#234b34]">Tableau de Bord</h1>
<p class="text-gray-500">Statistiques générales</p>
</div>

</div>

<!-- FILTRE -->
<form method="GET" class="bg-white rounded-3xl shadow-lg p-5 mb-6 grid md:grid-cols-4 gap-4">

<div>
<label class="font-bold">Date début</label>
<input type="date" name="date_debut" value="<?= $date_debut ?>" class="input input-bordered w-full">
</div>

<div>
<label class="font-bold">Date fin</label>
<input type="date" name="date_fin" value="<?= $date_fin ?>" class="input input-bordered w-full">
</div>

<div class="flex items-end">
<button class="btn bg-[#234b34] text-white w-full">Filtrer</button>
</div>
 <?php if ($role == 'Administrateur'): ?>
<div class="flex items-end">
<div class="bg-[#f7b500] text-[#234b34] w-full text-center py-3 rounded-2xl font-bold">
<?= $totalCommandes['total_commandes'] ?> Commandes
</div>
</div>
<?php endif ?>
</form>

<!-- CARDS STATS -->
 <?php if ($role == 'Administrateur'): ?>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

<div class="bg-white rounded-3xl shadow-xl p-6">

<div class="bg-white rounded-3xl shadow-xl p-6">
    <h2 class="text-xl font-bold text-[#234b34] mb-2">Total Ventes</h2>
    <p class="text-3xl font-bold text-[#f7b600]">
        <?= number_format($totalVente, 0, ',', ' ') ?> FCFA
    </p>
</div>

</div>

<div class="bg-white rounded-3xl shadow-xl p-6">
<h2 class="text-xl font-bold text-[#234b34] mb-2">Total Commandes</h2>
<p class="text-3xl font-bold text-[#f7b500]">
<?= $totalCommandes['total_commandes'] ?>
</p>
</div>

</div>
<?php endif; ?>
<!-- TABLEAUX GRID -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6" >

<!-- DERNIERES -->
<?php if(in_array("dernieres", $tablesToShow)): ?>
<div class="bg-white rounded-3xl shadow-xl p-5" style="background: #daa71d;">
<h2 class="text-2xl font-bold text-black mb-4">10 Dernières Commandes</h2>

<div class="overflow-x-auto">
<table class="table">
<thead style="color:black; font-size: 20px;">
<tr style="border: none">
<th>ID</th>
<th>Client</th>
<th>Montant</th>
<th>Date</th>
</tr>
</thead>

<tbody style="color:black; font-size: 15px;">
<?php foreach($dernieresCommandes as $cmd): ?>
<tr  style="border: none">
<td><?= $cmd['id'] ?></td>
<td><?= $cmd['client'] ?></td>
<td><?= number_format($cmd['montant_total'],0,',',' ') ?> FCFA</td>
<td><?= $cmd['date_creation'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
<?php endif; ?>

<!-- TOP COMMANDES -->
<?php if(in_array("top_commandes", $tablesToShow)): ?>
<div class="bg-white rounded-3xl shadow-xl p-5" style="background: #06662e;">
<h2 class="text-2xl font-bold text-white mb-4">Top 10 Commandes</h2>

<div class="overflow-x-auto">
<table class="table">
<thead style="color:white; font-size: 20px;">
<tr style="border: none">
<th>ID</th>
<th>Client</th>
<th>Montant</th>
</tr>
</thead>

<tbody style="color:white; font-size: 15px;">
<?php foreach($topCommandes as $cmd): ?>
<tr style="border: none">
<td><?= $cmd['id'] ?></td>
<td><?= $cmd['client'] ?></td>
<td><?= number_format($cmd['montant_total'],0,',',' ') ?> FCFA</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
<?php endif; ?>

<!-- VENDEURS -->
<?php if(in_array("vendeurs", $tablesToShow)): ?>
<div class="bg-white rounded-3xl shadow-xl p-5" style="background: #daa71d;">
<h2 class="text-2xl font-bold text-black mb-4">Top 10 Vendeurs</h2>

<table class="table">
<thead style="font-size: 20px; color: black">
<tr style="border: none">
<th>Nom</th>
<th>Commandes</th>
<th>Total Vente</th>
</tr>
</thead>

<tbody style="font-size: 15px; color: black">
<?php foreach($vendeurs as $v): ?>
<tr style="border: none">
<td><?= $v['Nom'] ?></td>
<td><?= $v['nb_commandes'] ?></td>
<td><?= number_format($v['total_vente'],0,',',' ') ?> FCFA</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>

<!-- PRODUITS -->
<?php if(in_array("produits", $tablesToShow)): ?>
<div class="bg-white rounded-3xl shadow-xl p-5" style="background: #06662e;">
<h2 class="text-2xl font-bold text-white mb-4">Top 10 Produits</h2>

<table class="table">
<thead style="font-size: 20px; color: white">
<tr style="border: none">
<th>Produit</th>
<th>Quantité</th>
</tr>
</thead>

<tbody style="font-size: 15px; color: white">
<?php foreach($produits as $p): ?>
<tr style="border: none">
<td><?= $p['nom'] ?></td>
<td><?= $p['total_quantite'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>

<!-- CLIENTS -->
<?php if(in_array("clients", $tablesToShow)): ?>
<div class="bg-white rounded-3xl shadow-xl p-5" style="background: #daa71d;">
<h2 class="text-2xl font-bold text-black mb-4">Top 10 Clients</h2>

<table class="table">
<thead style="font-size: 20px; color: black">
<tr style="border: none">
<th>Nom</th>
<th>Commandes</th>
<th>Total Achat</th>
</tr>
</thead>

<tbody style="font-size: 15px; color: black">
<?php foreach($clients as $c): ?>
<tr style="border: none">
<td><?= $c['Nom'] ?></td>
<td><?= $c['nb_commandes'] ?></td>
<td><?= number_format($c['total_achat'],0,',',' ') ?> FCFA</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>

<!-- RUPTURE -->
<?php if(in_array("ruptures", $tablesToShow)): ?>
<div class="bg-white rounded-3xl shadow-xl p-5" style="background:#f7c7be;">
<h2 class="text-2xl font-bold text-red-500 mb-4">Produits en Risque de Rupture</h2>

<table class="table">
<thead style="font-size: 20px">
<tr style="border: none">
<th>Produit</th>
<th>Stock</th>
</tr>
</thead>

<tbody style="font-size: 15px">
<?php foreach($ruptures as $r): ?>
<tr style="border: none">
<td><?= $r['nom'] ?></td>
<td class="text-red-500 font-bold"><?= $r['stock'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>

</div>

<!-- PAGINATION -->
<div class="flex justify-center gap-4 mt-6">

<?php if($page > 1): ?>
<a class="btn" href="?page=<?= $page-1 ?>&date_debut=<?= $date_debut ?>&date_fin=<?= $date_fin ?>">← Précédent</a>
<?php endif; ?>

<?php if($page < $totalPages): ?>
<a class="btn bg-[#234b34] text-white" href="?page=<?= $page+1 ?>&date_debut=<?= $date_debut ?>&date_fin=<?= $date_fin ?>">Suivant →</a>
<?php endif; ?>

</div>

</div>

</div>

<!-- SIDEBAR -->
<?php include("../compoment/sidebar.php"); ?>

</div>

</body>
</html>