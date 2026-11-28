<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f8f8f8] min-h-screen flex items-center justify-center px-4 py-10">

  <div class="w-full max-w-6xl bg-white rounded-[35px] overflow-hidden shadow-2xl grid md:grid-cols-2">

    <!-- PARTIE GAUCHE -->
    <div class="bg-[#234b34] text-white p-10 md:p-16 relative flex flex-col justify-center">

      <div class="absolute top-10 right-10 w-40 h-40 bg-[#f7b500] rounded-full opacity-20"></div>

      <h1 class="text-5xl font-extrabold leading-tight mb-6">
        Heureux de <br>
        Vous Revoir
      </h1>

      <p class="text-gray-200 leading-8 text-lg mb-8">
        Connectez-vous pour accéder à votre espace
        et profiter de toutes les fonctionnalités.
      </p>

      <div class="flex gap-4 flex-wrap">
        <div class="bg-[#f7b500] text-[#234b34] px-5 py-3 rounded-full font-semibold">
          Connexion Sécurisée
        </div>
        <div class="border border-white px-5 py-3 rounded-full">
          Interface Moderne
        </div>
      </div>

      <div class="mt-14 flex justify-center">
        <div class="relative">
          <div class="w-72 h-72 bg-[#f7b500] rounded-full absolute -top-4 -left-4"></div>
          <div class="relative w-72 h-72 bg-white rounded-full shadow-2xl flex items-center justify-center overflow-hidden">
            <h1 class="text-4xl font-extrabold leading-tight mb-12" style="color:#f7b500;">
              <span style="margin-left: 40px;">Bienvenue</span>
              <br><span style="margin-left: 60px;">Chez Shami </span>
              <span style="margin-left: 140px;">&</span><br>
              <span style="margin-left: 80px;"> ses Délices</span>
            </h1>
          </div>
        </div>
      </div>

    </div>

    <!-- PARTIE DROITE -->
    <div class="p-10 md:p-16 bg-white flex flex-col justify-center">

      <!-- ✅ CORRECTION 1 : htmlspecialchars() pour éviter le XSS -->
      <?php if (isset($_SESSION["error"])): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded-2xl mb-5 text-sm">
          <?= htmlspecialchars($_SESSION["error"]); ?>
        </div>
        <?php unset($_SESSION["error"]); ?>
      <?php endif; ?>

      <h2 class="text-5xl font-extrabold text-[#234b34] mb-3">
        Connexion
      </h2>

      <p class="text-gray-500 mb-8">
        Remplissez le formulaire pour accéder à votre compte
      </p>

      <form method="POST" action="traitement_connexion.php" class="space-y-5">

        <!-- TELEPHONE -->
        <div>
          <label class="block text-[#234b34] font-semibold mb-2">
            Téléphone
          </label>
          <!-- ✅ CORRECTION 2 : required ajouté -->
          <input type="tel"
            name="tel"
            placeholder="Entrez votre numéro"
            required
            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">
        </div>

        <!-- CODE -->
        <div>
          <label class="block text-[#234b34] font-semibold mb-2">
            Mot de passe
          </label>
          <!-- ✅ CORRECTION 2 : required ajouté -->
          <input type="password"
            name="code"
            placeholder="********"
            required
            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">
        </div>

        <button type="submit"
          class="w-full bg-[#f7b500] hover:bg-yellow-500 text-[#234b34] font-bold py-4 rounded-full transition duration-300 shadow-lg">
          Se connecter
        </button>

        <p class="text-center text-gray-500 mt-5">
          Pas encore de compte ?
          <a href="inscription.php" class="text-[#f7b500] font-bold hover:underline">
            S'inscrire
          </a>
        </p>

      </form>

    </div>

  </div>

</body>
</html>
