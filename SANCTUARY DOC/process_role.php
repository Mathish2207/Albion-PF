<?php
// Récupère le nom du rôle
$roleName = $_POST['roleName'];
$roleGrp = $_POST['roleGrp'];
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

// Enregistre le rôle dans la table role
$stmt = $pdo->prepare("INSERT INTO role (nom, grp) VALUES (:roleName, :roleGrp)");
$stmt->execute([':roleName' => $roleName,
        ':roleGrp' => $roleGrp]);

header('Location: view_role.php');
