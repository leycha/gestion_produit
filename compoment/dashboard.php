<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- NAVBAR -->
<nav class="navbar bg-[#f7b500] text-white shadow-md px-4">

    <!-- BTN SIDEBAR -->
    <label for="my-drawer-4"
           class="btn btn-square btn-ghost text-white">

        ☰

    </label>

    <!-- TITRE -->
    <div class="flex-1 px-4">

        <h1 class="text-xl font-bold">
            Tableau de Bord
        </h1>

    </div>

    <!-- PROFIL -->
    <div class="flex items-center gap-3">

        <div class="text-right hidden md:block">

       <p class="font-bold">
    <?= htmlspecialchars($_SESSION["nom"] ?? "") ?>
     </p>

      <p class="text-sm">
    <?= $_SESSION["role"] ?? "" ?>
     </p>

        </div>

    </div>

</nav>