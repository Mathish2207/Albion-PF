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
// R cup re l'ID de la composition   modifier
$id = (int)$_GET['id'];
// R cup re la composition
$stmt = $pdo->prepare("SELECT * FROM compo WHERE id = :id");
$stmt->execute([':id' => $id]);
$composition = $stmt->fetch(PDO::FETCH_ASSOC);

// R cup re les personnes de la composition
$stmt = $pdo->prepare("SELECT p.person_number, p.role, p.id AS person_id
    FROM persons p
    JOIN compo g ON p.compo_id = g.id
    WHERE g.id = :id");
$stmt->execute([':id' => $id]);
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Affichage de la composition
echo "<h2>Composition : " . htmlspecialchars($composition['name'] ?? '') . "</h2>";
echo "<ul>";
foreach ($persons as $person) {
    echo "<li>" . htmlspecialchars($person['person_number'] ?? '') . " : " . htmlspecialchars($person['role'] ?? '') . "</li>";
}
echo "</ul>";

// Formulaire pour modifier les r le
echo "<form method='post'>";
echo "<table>";
echo "<thead>";
echo "<tr>";
echo "<th>Num ro</th>";
echo "<th>R le actuel</th>";
echo "<th>R le modifier</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";
foreach ($persons as $person) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($person['person_number'] ?? '') . "</td>";
    echo "<td>" . htmlspecialchars($person['role'] ?? '') . "</td>";
    echo "<td>";
    echo "<select name='roles[" . htmlspecialchars($person['person_id'] ?? '') . "]' required>";
    echo "<option value=''></option>";
    $stmt = $pdo->prepare("SELECT nom FROM role");
    $stmt->execute();
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $role) {
        echo "<option value='" . htmlspecialchars($role['nom'] ?? '') . "' " . (isset($person['role']) && $person['role'] == $role['nom'] ? 'selected' : '') . ">" . htmlspecialchars($role['nom'] ?? '') . "</option>";
    }
    echo "</select>";
    echo "</td>";
    echo "</tr>";
}
echo "</tbody>";
echo "</table>";
echo "<div style='text-align: center; margin-top: 20px;'>";
echo "<button type='submit' class='btn'>Enregistrer les changements</button>";
echo "</div>";
echo "</form>";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['roles'])) {
    ob_start();
    foreach ($_POST['roles'] as $person_id => $role) {
        if (!empty($role)) {
            $stmt = $pdo->prepare("UPDATE persons SET role = :role WHERE id = :person_id");
            $stmt->execute([':role' => htmlspecialchars($role), ':person_id' => htmlspecialchars($person_id)]);
        }
    }
    header('Location: view_compo.php?id=' . $id);
    exit;
    ob_end_flush();
}

