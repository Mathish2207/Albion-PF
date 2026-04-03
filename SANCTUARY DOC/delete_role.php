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
// R cup re l'ID du r le   supprimer
$id = (int)$_GET['id'];

// Supprime le r le
$stmt = $pdo->prepare("DELETE FROM role WHERE id_role = :id");
$stmt->execute([':id' => $id]);

// Redirige vers la page de vue de role
header('Location: view_role.php');
