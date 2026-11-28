<?php
session_start();
session_unset();
session_destroy();
// ✅ CORRECTION : chemin relatif au lieu de chemin absolu fragile
header("Location: ../connexion.php");
exit();
?>
