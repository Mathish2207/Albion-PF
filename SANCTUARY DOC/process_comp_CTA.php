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
// Récupère l'ID du CTA
$id = $_REQUEST['cta_id'];

// Récupère la composition du CTA
$stmt = $pdo->prepare("SELECT g.name AS compo_name, c.nom AS cta_nom, c.compo_id
    FROM cta c
    JOIN compo g ON c.compo_id = g.id
    WHERE c.id = :id");
$stmt->execute([':id' => $id]);
$compo = $stmt->fetch(PDO::FETCH_ASSOC);

$inscrits = $_POST['inscrits'];

// Vérifie si le CTA est déjà enregistré
$stmt = $pdo->prepare("SELECT COUNT(*) AS count
    FROM pf
    WHERE cta_id = :id");
$stmt->execute([':id' => $id]);
$count = $stmt->fetchColumn();

if ($count > 0) {
    // Le CTA est déjà enregistré, on le modifie
    $stmt = $pdo->prepare("DELETE FROM pf WHERE cta_id = :cta_id");
    $stmt->execute([':cta_id' => $id]);

    $stmt = $pdo->prepare("INSERT INTO pf (cta_id, role, personne) VALUES (:cta_id, :role, :personne)");
    foreach ($inscrits as $i => $inscrit) {
        if (empty($inscrit)) {
            $inscrit = ' ';
        }
        $stmt->execute([
            ':cta_id' => $id,
            ':role' => $i,
            ':personne' => $inscrit
        ]);
    }
} else {
    // Le CTA n'est pas enregistré, on l'ajoute
    $stmt = $pdo->prepare("INSERT INTO pf (cta_id, role, personne) VALUES (:cta_id, :role, :personne)");
    foreach ($inscrits as $i => $inscrit) {
        if (empty($inscrit)) {
            $inscrit = ' ';
        }
        $stmt->execute([
            ':cta_id' => $id,
            ':role' => $i,
            ':personne' => $inscrit
        ]);
    }
}

// On redirige automatiquement
header('Location: view_comp_CTA.php?id=' . $id);

