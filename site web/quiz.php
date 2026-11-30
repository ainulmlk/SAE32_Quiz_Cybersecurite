<?php
session_start();   // la session garde en mémoire où en est le joueur
require 'includes/db.php';

// 1) Nouveau quiz : on tire 10 questions au hasard et on remet tout à zéro
if (isset($_GET['new']) || !isset($_SESSION['ids'])) {
    $ids = $pdo->query("SELECT que_id FROM Question")->fetchAll(PDO::FETCH_COLUMN);
    shuffle($ids);                              // mélange
    $_SESSION['ids'] = array_slice($ids, 0, 10); // garde les 10 premières
    $_SESSION['numero'] = 0;                    // question en cours (0 = la première)
    $_SESSION['reponses'] = [];                 // réponses choisies par le joueur
    $_SESSION['valide'] = false;                // true après un clic sur "Valider"
    if (isset($_GET['new'])) {
        header("Location: quiz.php");           // on enlève ?new=1 de l'adresse
        exit;
    }
}

$total  = count($_SESSION['ids']);
$numero = $_SESSION['numero'];

// 2) Quiz terminé : on va sur la page résultat
if ($numero >= $total) {
    header("Location: resultat.php");
    exit;
}

// 3) Le joueur a cliqué sur un bouton (Valider ou Question suivante)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['action'] == 'valider') {
        $_SESSION['reponses'][$numero] = (int) $_POST['reponse'];
        $_SESSION['valide'] = true;
    }
    if ($_POST['action'] == 'suivant') {
        $_SESSION['numero'] = $numero + 1;
        $_SESSION['valide'] = false;
    }
    header("Location: quiz.php");
    exit;
}

// 4) On lit dans la base la question en cours et ses réponses
$id_question = $_SESSION['ids'][$numero];

$req = $pdo->prepare("SELECT Question.enonce, Theme.name FROM Question
                      JOIN Theme ON Theme.theme_id = Question.theme_id
                      WHERE Question.que_id = ?");
$req->execute([$id_question]);
$question = $req->fetch();

$req = $pdo->prepare("SELECT * FROM Reponse WHERE question_id = ? ORDER BY rep_id");
$req->execute([$id_question]);
$reponses = $req->fetchAll();

// 5) Si le joueur a validé : a-t-il juste ? quelle est l'explication ?
$valide = $_SESSION['valide'];
$choix = $_SESSION['reponses'][$numero] ?? 0;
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

$fait = $numero;                 // nombre de questions terminées (pour la barre)
if ($valide) {
    $fait = $fait + 1;
}
$largeur = $fait / $total * 100;

$titre = 'Question';
$classe = '';
require 'includes/haut.php';
?>
<div class="qhead">
  <p class="label">Question <?= $numero + 1 ?> sur <?= $total ?> · <?= h($question['name']) ?></p>
  <a class="quit" href="index.php">Quitter</a>
</div>
<div class="progress"><div style="width:<?= $largeur ?>%"></div></div>
<h2><?= h($question['enonce']) ?></h2>

<?php if (!$valide) { ?>
  <!-- Pas encore validé : formulaire avec les choix -->
  <form method="post" action="quiz.php">
    <input type="hidden" name="action" value="valider">
    <fieldset>
      <?php foreach ($reponses as $i => $r) { ?>
        <label class="opt">
          <input type="radio" name="reponse" value="<?= $r['rep_id'] ?>" required>
          <span class="key"><?= $i + 1 ?></span>
          <span class="txt"><?= h($r['contenu']) ?></span>
        </label>
      <?php } ?>
    </fieldset>
    <div class="actions"><button class="btn" type="submit">Valider</button></div>
  </form>

<?php } else { ?>
  <!-- Déjà validé : on colorie la bonne réponse (vert) et la mauvaise (rouge) -->
  <fieldset>
    <?php foreach ($reponses as $i => $r) {
        $classe_css = '';
        $etiquette = '';
        if ($r['verifie'] == 1) {
            $classe_css = 'good';
            $etiquette = 'la bonne';
        } elseif ($r['rep_id'] == $choix) {
            $classe_css = 'bad';
            $etiquette = 'ton choix';
        }
    ?>
      <label class="opt locked <?= $classe_css ?>">
        <span class="key"><?= $i + 1 ?></span>
        <span class="txt"><?= h($r['contenu']) ?></span>
        <span class="tag"><?= $etiquette ?></span>
      </label>
    <?php } ?>
  </fieldset>

  <div class="feedback <?= $juste ? 'ok' : 'ko' ?>">
    <strong><?= $juste ? 'Bien joué !' : 'Pas tout à fait.' ?></strong>
    <p><?= h($explication) ?></p>
  </div>

  <form method="post" action="quiz.php" class="actions">
    <input type="hidden" name="action" value="suivant">
    <button class="btn" type="submit"><?= $numero == $total - 1 ? 'Voir ma note' : 'Question suivante' ?></button>
  </form>
<?php } ?>
<?php require 'includes/bas.php'; ?>
