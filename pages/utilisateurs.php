<?php
session_start();

require_once('../includes/auth.php');
checkLogin();
checkRole(['Administrateur', 'Vendeur']);

include_once("../config.php");

// pagination
$parPage = 5;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
$debut = ($page - 1) * $parPage;

$sqlCount = "SELECT COUNT(*) as total FROM utilisateurs";
$stmtCount = $PDO->query($sqlCount);
$total = $stmtCount->fetch()["total"];
$totalpage = ceil($total / $parPage);

$sql = "SELECT id, photo, Nom, Role, statut
        FROM utilisateurs";

if($_SESSION['role'] == 'Vendeur'){
    $sql .= " WHERE Role != 'Client'";
}

$sql .= " LIMIT :debut, :parPage";

$stmt = $PDO->prepare($sql);
$stmt->bindValue(':debut', $debut, PDO::PARAM_INT);
$stmt->bindValue(':parPage', $parPage, PDO::PARAM_INT);
$stmt->execute();
$tabPage = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>utilisateurs</title>

    <!-- Tailwind + DaisyUI -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@latest/dist/full.css" rel="stylesheet" />

</head>

<body>

<div class="drawer lg:drawer-open">
    
    <input id="my-drawer-4" type="checkbox" class="drawer-toggle" />

    <!-- CONTENU -->
    <div class="drawer-content">

        <?php include("../compoment/dashboard.php"); ?>

      
<div class="flex-1 bg-[#f8f8f8] min-h-screen">

  <!-- HEADER -->
  <div class="bg-white px-4 flex justify-between items-center shadow-sm border-b border-gray-100">
    
  <!-- FILTRES -->
  <div class="px-2 pt-4">

    <h1 class="text-gray-500 font-bold text-2xl mb-5">
      Filtrer les utilisateurs
    </h1>

    <div class="flex flex-wrap gap-4">

      <input type="text"
        id="filtreRole"
        placeholder="Filtrer par rôle"
        class="bg-white border border-gray-300 rounded-2xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-[#f7b500] w-72">

      <input type="text"
        id="filtrestatut"
        placeholder="Filtrer par statut"
        class="bg-white border border-gray-300 rounded-2xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-[#f7b500] w-72">

    </div>

  </div>
  <?php if($_SESSION['role'] == 'Administrateur'){ ?>
    <button
      onclick="document.getElementById('modalAdd').showModal()"style="margin-left:500px;"
      class="bg-[#f7b500] hover:bg-yellow-500 text-[#234b34] font-bold px-6 py-3  shadow-lg transition duration-300">

      + Ajouter

    </button>
        <?php } ?>
  </div>


  <!-- TABLE -->
  <div class="p-4 overflow-x-auto">

    <div class="bg-white rounded-[30px] shadow-xl overflow-hidden">

      <table class="w-full text-center" >

        <!-- HEAD -->
        <thead class="bg-[#234b34] text-white">

          <tr>
            <th class="p-5">✔</th>
            <th class="p-5">Profil</th>
            <th class="p-5">Nom</th>
            <th class="p-5">Rôle</th>
            <th class="p-5">Statut</th>
            <?php if($_SESSION['role'] == 'Administrateur'){ ?>
            <th class="p-5">Action</th>
             <?php } ?>
          </tr> 

        </thead>

        <!-- BODY -->
        <tbody>

          <?php foreach($tabPage as $val): ?>
          <?php
            $role = $val["Role"];
            $statut = $val["statut"];
          ?>

          <tr class="border-b hover:bg-yellow-50 transition duration-200">

            <!-- CHECKBOX -->
            <td class="p-5">
              <input type="checkbox"
                class="accent-[#f7b500] w-4 h-4">
            </td>

            <!-- PHOTO -->
            <td class="p-5">

             <?php
      $photo = !empty($val["photo"]) ? $val["photo"] : "default.png";
           ?>

<img src="../Photos/<?= htmlspecialchars($photo) ?>"
     class="w-14 h-14 rounded-full object-cover mx-auto border-4 border-[#f7b500] shadow">
            </td>

            <!-- NOM -->
            <td class="p-5 font-semibold text-[#234b34]">
              <?= $val["Nom"] ?>
            </td>

            <!-- ROLE -->
            <td class="p-5 text-gray-600">
              <?= $role ?>
            </td>

            <!-- STATUT -->
            <td class="p-5">

              <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                <?= $statut ?>

              </span>

            </td>

            <!-- ACTION -->
            <td class="p-5">

              <div class="flex justify-center gap-3">
<?php if($_SESSION['role'] == 'Administrateur'){ ?>
                <!-- MODIFIER -->
                <button
                  onclick="openEditModal('<?= $val['id'] ?>','<?= $val['Nom'] ?>','<?= $val['Role'] ?>','<?= $val['statut'] ?>')"

                  class="bg-[#234b34] hover:bg-[#1b3a29] text-white px-5 py-2 rounded-full text-sm font-semibold transition">

                  Modifier
                </button>

                <!-- SUPPRIMER -->
                <form method="POST" action="delete_utilisateur.php">

                  <input type="hidden" name="id" value="<?= $val['id'] ?>">

                  <button type="submit"
                    class="bg-[#f7b500] hover:bg-yellow-500 text-[#234b34] px-5 py-2 rounded-full text-sm font-bold transition">

                    Supprimer

                  </button>
<?php } ?>
                </form>

              </div>

            </td>

          </tr>

          <?php endforeach; ?>

        </tbody>

      </table>

    </div>

    <!-- PAGINATION -->
    <div class="flex justify-center items-center gap-3 mt-8 flex-wrap">

      <?php if($page > 1): ?>

        <a href="?page=<?= $page - 1 ?>"
          class="bg-[#234b34] text-white px-5 py-2 rounded-full hover:bg-[#1b3a29]">

          Précédent

        </a>

      <?php endif; ?>

      <?php for($i = 1; $i <= $totalpage; $i++): ?>

        <a href="?page=<?= $i ?>"
          class="px-4 py-2 rounded-full font-bold
          <?= ($i == $page)
            ? 'bg-[#f7b500] text-[#234b34]'
            : 'bg-white text-[#234b34] border border-gray-300' ?>">

          <?= $i ?>

        </a>

      <?php endfor; ?>

      <?php if($page < $totalpage): ?>

        <a href="?page=<?= $page + 1 ?>"
          class="bg-[#234b34] text-white px-5 py-2 rounded-full hover:bg-[#1b3a29]">

          Suivant

        </a>

      <?php endif; ?>

    </div>

  </div>

</div>

<!-- MODAL AJOUT -->
<dialog id="modalAdd"
  class="rounded-[30px] p-8 w-[450px] backdrop:bg-black/40">

  <h2 class="text-3xl font-extrabold text-[#234b34] mb-6">
    Ajouter utilisateur
  </h2>

  <form method="POST"
    action="../traitement1.php"
    class="space-y-5"
    enctype="multipart/form-data">

    <input type="text"
      name="nom"
      placeholder="Nom"
      class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">

    <input type="text"
      name="adresse"
      placeholder="Adresse"
      class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">

    <input type="tel"
      name="tel"
      placeholder="Téléphone"
      class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">

    <select name="role"
      class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">

      <option value="">Choisir un rôle</option>
      <option value="vendeur">Vendeur</option>
      <option value="fournisseur">Fournisseur</option>
      <option value="client">Client</option>

    </select>

    <input type="file"
      name="image"
      class="w-full text-sm">

    <input type="password"
      name="code"
      placeholder="Code"
      class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">

    <button
      class="w-full bg-[#f7b500] hover:bg-yellow-500 text-[#234b34] py-4 rounded-full font-bold transition">

      Enregistrer

    </button>

    <button type="button"
      onclick="modalAdd.close()"
      class="w-full text-gray-500 font-semibold">

      Annuler

    </button>

  </form>

</dialog>

<!-- MODAL MODIFIER -->
<dialog id="modalEdit"
  class="rounded-[30px] p-8 w-[450px] backdrop:bg-black/40">

  <h2 class="text-3xl font-extrabold text-[#234b34] mb-6">
    Modifier utilisateur
  </h2>

  <form method="POST"
    action="modifier_utilisateur.php"
    enctype="multipart/form-data"
    class="space-y-5">

    <!-- ID -->
    <input type="hidden" name="id" id="edit_id">

    <!-- NOM -->
    <input type="text"
      name="Nom"
      id="edit_nom"
      class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">

    <!-- ROLE -->
    <select name="Role"
      id="edit_role"
      class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">

      <option value="vendeur">Vendeur</option>
      <option value="fournisseur">Fournisseur</option>
      <option value="client">Client</option>

    </select>

    <!-- STATUT -->
    <select name="statut"
      id="edit_statut"
      class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">

      <option value="valide">Valide</option>
      <option value="en-attente">En attente</option>

    </select>

    <!-- PHOTO -->
    <input type="file"
      name="photo"
      id="edit_photo"
      accept="image/*">

    <!-- BTN -->
    <button
      class="w-full bg-[#234b34] hover:bg-[#1b3a29] text-white py-4 rounded-full font-bold transition">

      Modifier

    </button>

    <button type="button"
      onclick="modalEdit.close()"
      class="w-full text-gray-500 font-semibold">

      Annuler

    </button>

  </form>

</dialog>

    </div>

    <!-- SIDEBAR -->
    <?php include("../compoment/sidebar.php"); ?>

</div>
<script>
function openEditModal(id, nom, role, statut){
  document.getElementById("edit_id").value = id;
  document.getElementById("edit_nom").value = nom;
  document.getElementById("edit_role").value = role;
  document.getElementById("edit_statut").value = statut;

  document.getElementById("modalEdit").showModal();
}
let lignes = document.querySelectorAll("tbody tr");
document.getElementById("filtreRole").addEventListener("keyup", function () {
    let filtre = this.value.toLowerCase();

    lignes.forEach(function (ligne) {
        let Role = ligne.children[3]?.textContent.toLowerCase() || "";

        ligne.style.display = Role.includes(filtre) ? "" : "none";
    });
});

document.getElementById("filtrestatut").addEventListener("keyup", function () {
    let filtre = this.value.toLowerCase();

    lignes.forEach(function (ligne) {
        let statut = ligne.children[4]?.textContent.toLowerCase() || "";

        ligne.style.display = statut.includes(filtre) ? "" : "none";
    });
});
</script>
</body>
</html>