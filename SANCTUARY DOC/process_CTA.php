<?php
// Récupère le nom du rôle
$nom = $_POST['nom'];
$compo = $_POST['compo'];
var_dump($compo);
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
// Enregistre le CTA
$stmt = $pdo->prepare("INSERT INTO cta (nom, compo_id) VALUES (:nom, :compo_id)");
$stmt->execute([
    ':nom' => $nom,
    ':compo_id' => $compo
]);
header('Location: view_CTA.php');
