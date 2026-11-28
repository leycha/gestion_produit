<?php
session_start();

require_once("../includes/auth.php");

checkLogin();
checkRole("Administrateur");

include_once("../config.php");
// ================= FOURNISSEURS =================
$sql = "SELECT * FROM utilisateurs WHERE Role='fournisseur'";
$stmt = $PDO->prepare($sql);
$stmt->execute();
$tab = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ================= PAGINATION =================
$parPage = 3;

$page = isset($_GET["page"])
? (int)$_GET["page"]
: 1;

$total = count($tab);

$totalpage = ceil($total / $parPage);

$debut = ($page - 1) * $parPage;

$tabPage = array_slice($tab, $debut, $parPage);
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Fournisseurs</title>

<script src="https://cdn.tailwindcss.com"></script>

<link
href="https://cdn.jsdelivr.net/npm/daisyui@latest/dist/full.css"
rel="stylesheet"/>

</head>

<body class="bg-[#f8f8f8]">

<div class="drawer lg:drawer-open">

<input
id="my-drawer-4"
type="checkbox"
class="drawer-toggle"/>

<!-- ================= CONTENT ================= -->
<div class="drawer-content flex flex-col">

<?php include("../compoment/dashboard.php"); ?>

<div class="p-6">

<!-- ================= HEADER ================= -->
<div class="flex justify-between items-center mb-6">

<h1 class="text-3xl font-bold text-[#234b34]">
Gestion des Fournisseurs
</h1>

<button
onclick="modalAjout.showModal()"
class="bg-[#f7b500] hover:bg-yellow-500 text-black font-bold px-5 py-3">

+ Ajouter Fournisseur

</button>

</div>

<!-- ================= MESSAGE ================= -->
<?php if(isset($_SESSION['success'])): ?>

<div class="alert alert-success mb-4">

<?= $_SESSION['success']; ?>

</div>

<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>

<div class="alert alert-error mb-4">

<?= $_SESSION['error']; ?>

</div>

<?php unset($_SESSION['error']); endif; ?>

<!-- ================= FILTRE ================= -->
<input
id="filtreNom"
class="input input-bordered w-full max-w-md mb-6"
placeholder="Rechercher...">

<!-- ================= CARDS ================= -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

<?php foreach($tabPage as $val): ?>

<div
class="bg-white p-5 rounded-3xl shadow"
style="background-color:#8fc994">

<img
src="../Photos/<?= $val['photo'] ?>"
class="w-16 h-16 rounded-full border-4 border-[#f7b500] object-cover">

<h2 class="text-xl font-bold mt-3">

<?= $val['Nom'] ?>

</h2>

<p class="mt-2">
Adresse : <?= $val['Adresse'] ?>
</p>

<p>
Téléphone : <?= $val['Telephone'] ?>
</p>

<p class="mt-2 font-bold
<?= $val['statut'] == 'valide'
? 'text-green-700'
: 'text-yellow-700'
?>">

Statut : <?= $val['statut'] ?>

</p>

<!-- ================= ACTIONS ================= -->
<div class="flex gap-3 mt-4">

<!-- MODIFIER -->
<button
onclick="openEditModal(
<?= $val['id'] ?>,
'<?= htmlspecialchars($val['Nom'], ENT_QUOTES) ?>',
'<?= htmlspecialchars($val['Adresse'], ENT_QUOTES) ?>',
'<?= htmlspecialchars($val['Telephone'], ENT_QUOTES) ?>',
'<?= $val['statut'] ?>'
)"
class="flex-1 bg-[#234b34] text-white px-4 py-2 rounded-full hover:bg-[#1b3b29]">

Modifier

</button>

<!-- SUPPRIMER -->
<form
method="POST"
action="delete_fournisseur.php"
onsubmit="return confirm('Voulez-vous vraiment supprimer ce fournisseur ?')"
class="flex-1">

<input
type="hidden"
name="id"
value="<?= $val['id'] ?>">

<button
type="submit"
class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-full">

Supprimer

</button>

</form>

</div>

</div>

<?php endforeach; ?>

</div>

<!-- ================= PAGINATION ================= -->
<div class="flex justify-center mt-8 gap-2">

<?php for($i = 1; $i <= $totalpage; $i++): ?>

<a
href="?page=<?= $i ?>"
class="btn <?= ($page == $i) ? 'btn-warning' : 'btn-outline' ?>">

<?= $i ?>

</a>

<?php endfor; ?>

</div>

</div>

<!-- ================= MODAL MODIFIER ================= -->
<dialog id="modalEdit" class="modal">

<div class="modal-box">

<h2 class="text-2xl font-bold mb-4">

Modifier Fournisseur

</h2>

<form method="POST" action="update_fournisseur.php">

<input
type="hidden"
name="id"
id="edit_id">

<input
id="edit_nom"
name="nom"
placeholder="Nom"
class="input input-bordered w-full mb-3"
required>

<input
id="edit_adresse"
name="adresse"
placeholder="Adresse"
class="input input-bordered w-full mb-3"
required>

<input
id="edit_tel"
name="tel"
placeholder="Téléphone"
class="input input-bordered w-full mb-3"
required>

<select
id="edit_statut"
name="statut"
class="select select-bordered w-full mb-4">

<option value="valide">
Valide
</option>

<option value="en-attente">
En attente
</option>

</select>

<button
type="submit"
class="bg-[#f7b500] hover:bg-yellow-500 w-full py-3 rounded-full font-bold">

Modifier

</button>

</form>

<button
onclick="modalEdit.close()"
class="btn w-full mt-3">

Annuler

</button>

</div>

</dialog>

<!-- ================= MODAL AJOUT ================= -->
<dialog id="modalAjout" class="modal">

<div class="modal-box">

<h2 class="text-2xl font-bold mb-4">

Ajouter Fournisseur

</h2>

<form
method="POST"
action="add_fournisseur.php"
enctype="multipart/form-data">

<input
type="text"
name="nom"
placeholder="Nom"
class="input input-bordered w-full mb-3"
required>

<input
type="text"
name="adresse"
placeholder="Adresse"
class="input input-bordered w-full mb-3"
required>

<input
type="text"
name="telephone"
placeholder="Téléphone"
class="input input-bordered w-full mb-3"
required>

<input
type="password"
name="Code"
placeholder="Votre code"
class="input input-bordered w-full mb-3"
required>

<input
type="file"
name="photo"
class="file-input file-input-bordered w-full mb-3"
required>



<button
type="submit"
class="bg-[#234b34] hover:bg-[#1b3b29] text-white w-full py-3 rounded-full font-bold">

Ajouter

</button>

</form>

<button
onclick="modalAjout.close()"
class="btn w-full mt-3">

Annuler

</button>

</div>

</dialog>

</div>

<!-- ================= SIDEBAR ================= -->
<?php include("../compoment/sidebar.php"); ?>

</div>

<!-- ================= SCRIPT ================= -->
<script>

function openEditModal(id, nom, adresse, tel, statut){

document.getElementById("edit_id").value = id;
document.getElementById("edit_nom").value = nom;
document.getElementById("edit_adresse").value = adresse;
document.getElementById("edit_tel").value = tel;
document.getElementById("edit_statut").value = statut;

document.getElementById("modalEdit").showModal();
}

// ================= FILTRE =================
document
.getElementById("filtreNom")
.addEventListener("keyup", function(){

let val = this.value.toLowerCase();

document.querySelectorAll(".grid > div")
.forEach(card => {

let text = card.innerText.toLowerCase();

card.style.display =
text.includes(val)
? ""
: "none";

});

});

</script>

</body>
</html>