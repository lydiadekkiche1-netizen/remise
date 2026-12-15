<?php
require_once __DIR__ . '/../src/Remise.php';

$montant = isset($_POST['montant']) ? (float) $_POST['montant'] : 0;
$remise = new Remise();
$resultat = $remise->calcul($montant);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Résultat</title></head>
<body>
  <p>10 % de <?= htmlspecialchars($montant) ?> = <?= $resultat ?></p>
  <a href="index.php">Retour</a>
</body>
</html>