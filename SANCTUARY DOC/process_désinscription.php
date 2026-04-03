<?php
// Informations de connexion à la base de données
$host = 'localhost';
$db = 'composition';
$user = 'root'; // Remplacez par votre nom d'utilisateur de la base de données
$pass = ''; // Remplacez par votre mot de passe de la base de données

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// R cup re l'ID de la personne   supprimer
$pseudo = $_REQUEST['pseudo'] ?? null;
$cta = $_REQUEST['cta'] ?? null;
var_dump($pseudo, $cta);

// Supprime la personne
$stmt = $pdo->prepare("DELETE FROM inscription WHERE pseudo = :pseudo AND cta_id = :cta");
$stmt->execute([':pseudo' => $pseudo, ':cta' => $cta]);

// Redirige vers la page de vue des inscrits

header('Location: index.php');
