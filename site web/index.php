<?php
$titre = 'Accueil';
$classe = 'wide';
$meilleur = $_COOKIE['meilleur'] ?? null;   // meilleur score gardé dans un cookie du navigateur
require 'includes/haut.php';
?>
<?php if ($meilleur !== null) { ?>
  <p class="note best">Ton meilleur score : <?= (int) $meilleur ?>/10</p>
<?php } ?>

<h1>Tu te crois à l'abri des pirates ?</h1>
<p class="lead">Dix questions pour tester tes réflexes en cybersécurité. Compte trois minutes, et tu verras la correction question par question à la fin.</p>
<div class="actions">
  <a class="btn" href="quiz.php?new=1">Je me lance</a>
</div>
<ol class="steps">
  <li>Tu choisis une réponse parmi quatre.</li>
  <li>Tu valides et tu lis l'explication tout de suite.</li>
  <li>À la fin, tu découvres ta note et tu peux revoir tes erreurs.</li>
</ol>
<?php require 'includes/bas.php'; ?>
