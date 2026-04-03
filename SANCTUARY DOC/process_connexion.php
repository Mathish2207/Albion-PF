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
// R cup re les donn es du formulaire
$pseudo = $_REQUEST['pseudo'];
$pass = $_REQUEST['pass'];

session_start();

// V rifie si le pseudo existe
$stmt = $pdo->prepare("SELECT pass FROM connexion WHERE pseudo = :pseudo");
$stmt->execute([':pseudo' => $pseudo]);

if ($stmt->rowCount() > 0) {
    $pass_verify = $stmt->fetchColumn();
    if (password_verify($pass, $pass_verify)) {
        // Connexion ok
        $_SESSION['connected'] = true;
        header('Location: view_admin.php');
        exit;
    } else {
        // Erreur de connexion
        echo'Connexion nok';
        exit;
    }
} else {
    // Le pseudo n'existe pas
    echo'Pseudo inconnu';
    exit;
}

