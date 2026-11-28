<?php
// ✅ CORRECTION 1 : session_start() si pas encore démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page = basename($_SERVER['PHP_SELF']);
?>

<!-- SIDEBAR -->
<div class="w-72 min-h-screen bg-[#234b34] text-white p-8 flex flex-col justify-between shadow-2xl">

  <!-- TOP -->
  <div>

    <!-- LOGO -->
    <div class="flex items-center gap-3 mb-8">
      <div class="w-12 h-12 bg-[#f7b500] rounded-full flex items-center justify-center text-[#234b34] font-bold text-xl shadow-lg">
        S
      </div>
      <h2 class="text-3xl font-extrabold">Shami</h2>
    </div>

    <!-- ✅ CORRECTION 2 : afficher les infos de l'utilisateur connecté -->
    <?php if (isset($_SESSION["nom"])): ?>
    <div class="flex items-center gap-3 mb-8 bg-[#1b3a29] rounded-2xl p-4">
      <div class="w-10 h-10 bg-[#f7b500] rounded-full flex items-center justify-center text-[#234b34] font-bold">
        <?= strtoupper(substr($_SESSION["nom"], 0, 1)); ?>
      </div>
      <div>
        <p class="font-semibold text-sm"><?= htmlspecialchars($_SESSION["nom"]); ?></p>
        <p class="text-xs text-[#f7b500] capitalize"><?= htmlspecialchars($_SESSION["role"]); ?></p>
      </div>
    </div>
    <?php endif; ?>

    <!-- MENU -->
    <ul class="space-y-2">

      <!-- ✅ CORRECTION 3 : un seul lien Dashboard, chemin cohérent -->
      <li>
        <a href="../pages/dashboard.php"
          class="flex items-center gap-3 px-5 py-4 rounded-2xl font-semibold transition
          <?= ($page == 'dashboard.php') ? 'bg-[#f7b500] text-[#234b34]' : 'text-white hover:bg-[#f7b500] hover:text-[#234b34]' ?>">
          <span class="text-xl">📊</span>
          Dashboard
        </a>
      </li>

      <!-- UTILISATEURS -->
      <li>
        <a href="../pages/utilisateurs.php"
          class="flex items-center gap-3 px-5 py-4 rounded-2xl font-semibold transition
          <?= ($page == 'utilisateurs.php') ? 'bg-[#f7b500] text-[#234b34]' : 'text-white hover:bg-[#f7b500] hover:text-[#234b34]' ?>">
          <!-- ✅ CORRECTION 4 : icône propre par section -->
          <span class="text-xl">👥</span>
          Utilisateurs
        </a>
      </li>

      <!-- COMMANDES -->
      <li>
        <a href="../pages/commandes.php"
          class="flex items-center gap-3 px-5 py-4 rounded-2xl font-semibold transition
          <?= ($page == 'commandes.php') ? 'bg-[#f7b500] text-[#234b34]' : 'text-white hover:bg-[#f7b500] hover:text-[#234b34]' ?>">
          <span class="text-xl">📦</span>
          Commandes
        </a>
      </li>

      <!-- PRODUITS -->
      <li>
        <a href="../pages/produits.php"
          class="flex items-center gap-3 px-5 py-4 rounded-2xl font-semibold transition
          <?= ($page == 'produits.php') ? 'bg-[#f7b500] text-[#234b34]' : 'text-white hover:bg-[#f7b500] hover:text-[#234b34]' ?>">
          <span class="text-xl">🛒</span>
          Produits
        </a>
      </li>

      <!-- VENTES & FACTURES -->
      <li>
        <a href="../pages/ventes.php"
          class="flex items-center gap-3 px-5 py-4 rounded-2xl font-semibold transition
          <?= ($page == 'ventes.php') ? 'bg-[#f7b500] text-[#234b34]' : 'text-white hover:bg-[#f7b500] hover:text-[#234b34]' ?>">
          <span class="text-xl">🧾</span>
          Ventes & Factures
        </a>
      </li>

      <!-- FOURNISSEURS -->
      <li>
        <a href="../pages/fournisseurs.php"
          class="flex items-center gap-3 px-5 py-4 rounded-2xl font-semibold transition
          <?= ($page == 'fournisseurs.php') ? 'bg-[#f7b500] text-[#234b34]' : 'text-white hover:bg-[#f7b500] hover:text-[#234b34]' ?>">
          <span class="text-xl">🏭</span>
          Fournisseurs
        </a>
      </li>

      <!-- APPROVISIONNEMENT -->
      <li>
        <a href="../pages/approvisionnements.php"
          class="flex items-center gap-3 px-5 py-4 rounded-2xl font-semibold transition
          <?= ($page == 'approvisionnements.php') ? 'bg-[#f7b500] text-[#234b34]' : 'text-white hover:bg-[#f7b500] hover:text-[#234b34]' ?>">
          <span class="text-xl">🔄</span>
          Approvisionnement
        </a>
      </li>

    </ul>

  </div>

  <!-- BOTTOM -->
  <div class="mt-10">

    <div class="bg-[#1b3a29] rounded-3xl p-6 border border-[#f7b500]">
      <h3 class="text-[#f7b500] font-bold text-lg mb-2">Shami & ses Délices</h3>
      <p class="text-sm text-gray-300 leading-6">
        Gérez facilement vos produits,
        commandes et utilisateurs
        depuis votre tableau de bord.
      </p>
      <!-- ✅ CORRECTION 5 : bouton déconnexion en bas de sidebar -->
      <a href="../deconnexion.php"
        class="mt-5 block w-full bg-[#f7b500] text-[#234b34] py-3 rounded-full font-bold hover:bg-yellow-400 transition text-center">
        🚪 Déconnexion
      </a>
    </div>

  </div>

</div>
