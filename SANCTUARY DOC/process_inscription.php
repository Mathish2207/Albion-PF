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

// Vérifie si la personne est déjà inscrite
$stmt = $pdo->prepare("SELECT joue FROM inscription WHERE pseudo = :pseudo AND cta_id = :cta_id");
$stmt->execute([
    ':pseudo' => $_POST['pseudo'],
    ':cta_id' => $_POST['cta']
]);
$inscription = $stmt->fetch();
if ($inscription) {
    // La personne est déjà inscrite, on met à jour la variable joue
    $rolePlay = '';
    if (isset($_POST['role'])) {
        $rolePlay = implode(',', $_POST['role']);
    }
    $stmt = $pdo->prepare("UPDATE inscription SET joue = :joue WHERE pseudo = :pseudo AND cta_id = :cta_id");
    $stmt->execute([
        ':joue' => $rolePlay,
        ':pseudo' => $_POST['pseudo'],
        ':cta_id' => $_POST['cta']
    ]);
} else {
    // La personne n'est pas encore inscrite, on l'ajoute
    $rolePlay = '';
    if (isset($_POST['role'])) {
        $rolePlay = implode(',', $_POST['role']);
    }
    $stmt = $pdo->prepare("INSERT INTO inscription (pseudo, cta_id, joue) VALUES (:pseudo, :cta_id, :joue)");
    $stmt->execute([
        ':pseudo' => $_POST['pseudo'],
        ':cta_id' => $_POST['cta'],
        ':joue' => $rolePlay
    ]);
}
$inscriptionId = $pdo->lastInsertId();
header('Location: index.php');

