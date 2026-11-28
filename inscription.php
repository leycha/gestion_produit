<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f8f8f8] min-h-screen flex items-center justify-center px-4 py-10">

  <div class="w-full max-w-6xl bg-white rounded-[35px] overflow-hidden shadow-2xl grid md:grid-cols-2">

    <!-- PARTIE GAUCHE -->
    <div class="bg-[#234b34] text-white p-10 md:p-16 relative flex flex-col justify-center">

      <div class="absolute top-10 right-10 w-40 h-40 bg-[#f7b500] rounded-full opacity-20"></div>

      <h1 class="text-5xl font-extrabold leading-tight mb-12">
        Heureux de <br>
        Vous voir
      </h1>

      <p class="text-gray-200 leading-8 text-lg mb-8">
        Créez votre compte pour découvrir nos services
        et profiter d'une expérience moderne et élégante.
      </p>

      <div class="flex gap-4 flex-wrap">
        <div class="bg-[#f7b500] text-[#234b34] px-5 py-3 rounded-full font-semibold">
          Design Moderne
        </div>
        <div class="border border-white px-5 py-3 rounded-full">
          Interface Élégante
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
    <div class="p-10 md:p-16 bg-white">

      <!-- ✅ CORRECTION 1 : htmlspecialchars() sur tous les messages session -->
      <?php if (isset($_SESSION["tel"])): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded-2xl mb-5 text-sm">
          <?= htmlspecialchars($_SESSION["tel"]); ?>
        </div>
        <?php unset($_SESSION["tel"]); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION["R"])): ?>
        <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-5 text-sm">
          <?= htmlspecialchars($_SESSION["R"]); ?>
        </div>
        <?php unset($_SESSION["R"]); ?>
      <?php endif; ?>

      <h2 class="text-5xl font-extrabold text-[#234b34] mb-3">
        Inscription
      </h2>

      <p class="text-gray-500 mb-8">
        Remplissez le formulaire pour créer votre compte
      </p>

      <form method="POST" action="traitement.php" class="space-y-5" enctype="multipart/form-data">

        <!-- NOM -->
        <div>
          <label class="block text-[#234b34] font-semibold mb-2">Nom</label>
          <!-- ✅ CORRECTION 2 : required sur tous les champs -->
          <input type="text" name="nom" placeholder="Entrez votre nom" required
            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">
        </div>

        <!-- ADRESSE -->
        <div>
          <label class="block text-[#234b34] font-semibold mb-2">Adresse</label>
          <input type="text" name="adresse" placeholder="Entrez votre adresse" required
            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">
        </div>

        <!-- TELEPHONE -->
        <div>
          <label class="block text-[#234b34] font-semibold mb-2">Téléphone</label>
          <input type="tel" name="tel" placeholder="Entrez votre numéro" required
            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">
        </div>

        <!-- ROLE -->
        <div>
          <label class="block text-[#234b34] font-semibold mb-2">Rôle</label>
          <!-- ✅ CORRECTION 3 : "admin" retiré du formulaire public -->
          <select name="role" required
            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500] text-gray-600">
            <option value="">Choisir un rôle</option>
            <option value="vendeur">Vendeur</option>
            <option value="fournisseur">Fournisseur</option>
            <option value="client">Client</option>
            <!-- "admin" retiré : seul un admin existant peut créer un autre admin -->
          </select>
        </div>

        <!-- PHOTO -->
        <div>
          <label class="block text-[#234b34] font-semibold mb-2">Photo</label>
          <input type="file" name="image" accept="image/*"
            class="w-full text-sm text-gray-600
            file:mr-4 file:py-3 file:px-5
            file:rounded-full file:border-0
            file:font-semibold
            file:bg-[#234b34]
            file:text-white
            hover:file:bg-[#1b3a29]">
        </div>

        <!-- CODE -->
        <div>
          <label class="block text-[#234b34] font-semibold mb-2">Code</label>
          <input type="password" name="code" placeholder="********" required
            class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-[#f7b500]">
        </div>

        <button type="submit"
          class="w-full bg-[#f7b500] hover:bg-yellow-500 text-[#234b34] font-bold py-4 rounded-full transition duration-300 shadow-lg">
          S'inscrire
        </button>

        <p class="text-center text-gray-500 mt-5">
          Vous avez déjà un compte ?
          <a href="connexion.php" class="text-[#f7b500] font-bold hover:underline">
            Se connecter
          </a>
        </p>

      </form>

    </div>

  </div>

</body>
</html>
