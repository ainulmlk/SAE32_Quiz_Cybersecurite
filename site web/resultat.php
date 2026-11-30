<?php
session_start();
require 'includes/db.php';

// Si le quiz n'est pas terminé, retour au quiz
if (!isset($_SESSION['ids']) || $_SESSION['numero'] < count($_SESSION['ids'])) {
    header("Location: quiz.php");
    exit;
}

// On recalcule la note : pour chaque question, on regarde si le joueur a choisi la bonne réponse
$score = 0;
$corrections = [];
foreach ($_SESSION['ids'] as $n => $id_question) {
    $req = $pdo->prepare("SELECT enonce FROM Question WHERE que_id = ?");
    $req->execute([$id_question]);
    $enonce = $req->fetchColumn();

    $req = $pdo->prepare("SELECT * FROM Reponse WHERE question_id = ? ORDER BY rep_id");
    $req->execute([$id_question]);
    $reponses = $req->fetchAll();

    $choix = $_SESSION['reponses'][$n] ?? 0;
    $juste = false;
    $explication = '';
    foreach ($reponses as $r) {
        if ($r['verifie'] == 1) {
            $explication = $r['explications'];
            if ($r['rep_id'] == $choix) {
                $juste = true;
            }
        }
    }
    if ($juste) {
        $score = $score + 1;
    }
    $corrections[] = ['enonce' => $enonce, 'reponses' => $reponses, 'choix' => $choix,
                      'juste' => $juste, 'explication' => $explication];
}
$total = count($corrections);

// Meilleur score gardé dans un cookie (valable 1 an)
$ancien = $_COOKIE['meilleur'] ?? -1;
if ($score > $ancien) {
    setcookie('meilleur', $score, time() + 365 * 24 * 3600, '/');
}

// Petit commentaire selon la note
if ($score == $total) {
    $remarque = 'Sans faute, bravo !';
} elseif ($score >= $total * 0.8) {
    $remarque = 'Très bien, il ne manque presque rien.';
} elseif ($score >= $total * 0.5) {
    $remarque = 'Pas mal ! Relis tes erreurs plus bas.';
} else {
    $remarque = 'Courage, regarde la correction et retente.';
}

$titre = 'Résultat';
$classe = 'wide';
require 'includes/haut.php';
?>
<p class="label">Ta note</p>
<div class="grade">
  <svg viewBox="0 0 300 160" preserveAspectRatio="none" aria-hidden="true"><path d="M150 10C60 8 8 45 14 82C20 125 90 152 160 148C238 144 292 108 286 68C280 28 210 6 128 16"/></svg>
  <span><?= $score ?></span><span class="total">/<?= $total ?></span>
</div>
<p class="remark"><?= $remarque ?></p>
<div class="actions"><a class="btn" href="quiz.php?new=1">Recommencer</a></div>

<section class="review">
  <h2>La correction</h2>
  <?php foreach ($corrections as $n => $c) { ?>
    <details class="q <?= $c['juste'] ? 'ok' : 'ko' ?>">
      <summary class="q-head">
        <span class="mark"><?= $c['juste'] ? '✓' : '✕' ?></span>
        <span class="q-title"><?= $n + 1 ?>. <?= h($c['enonce']) ?></span>
        <svg class="chev" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6l5 5 5-5"/></svg>
      </summary>
      <div class="q-body"><div>
        <ul class="answers">
          <?php foreach ($c['reponses'] as $r) {
              $classe_css = '';
              $etiquette = '';
              if ($r['verifie'] == 1) {
                  $classe_css = 'good';
                  $etiquette = 'la bonne';
              } elseif ($r['rep_id'] == $c['choix']) {
                  $classe_css = 'bad';
                  $etiquette = 'ton choix';
              }
          ?>
            <li class="<?= $classe_css ?>"><span><?= h($r['contenu']) ?></span><span class="tag"><?= $etiquette ?></span></li>
          <?php } ?>
        </ul>
        <p class="explain"><?= h($c['explication']) ?></p>
      </div></div>
    </details>
  <?php } ?>
</section>
<?php require 'includes/bas.php'; ?>
