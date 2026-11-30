<?php
// Connexion à la base de données.
// XAMPP : utilisateur "root" et mot de passe vide. Sur la VM : mettre l'utilisateur et le mot de passe créés.
$host = 'localhost';
$base = 'quiz_db';
$user = 'root';
$mdp  = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$base;charset=utf8mb4", $user, $mdp);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);        // afficher les erreurs SQL
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);   // résultats sous forme de tableau
} catch (PDOException $e) {
    die("Connexion à la base impossible : " . $e->getMessage());
}

// Protège un texte venant de la base avant de l'afficher dans la page (évite d'injecter du HTML)
function h($texte) {
    return htmlspecialchars($texte);
}
