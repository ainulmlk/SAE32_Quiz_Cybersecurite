<?php
// http://IP/export : publie les questions au format JSON demandé par le sujet
require '../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

$quizz = [];
$questions = $pdo->query("SELECT que_id, type, enonce FROM Question ORDER BY que_id")->fetchAll();

foreach ($questions as $q) {
    $req = $pdo->prepare("SELECT contenu, explications, verifie FROM Reponse WHERE question_id = ? ORDER BY rep_id");
    $req->execute([$q['que_id']]);

    $reponses = [];
    foreach ($req->fetchAll() as $r) {
        $reponses[] = ['reponse' => [
            'type'    => 'texte',
            'contenu' => $r['contenu'],
            'valide'  => $r['verifie'] == 1,
            'explications' => $r['explications'],   // champ en plus (autorisé : "au minimum")
        ]];
    }
    $quizz[] = ['question' => ['type' => $q['type'], 'enonce' => $q['enonce'], 'reponses' => $reponses]];
}

echo json_encode(['quizz' => $quizz], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
