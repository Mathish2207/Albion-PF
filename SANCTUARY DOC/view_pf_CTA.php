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
//recuperer l'id du cta
$id = $_REQUEST['id_cta'];

$compoName = $_REQUEST['compoName'] ?? '';?>
<h1>Assignation des rôles pour la composition « <?= $compoName ?> »</h1>

<?php
// Récupère la composition
$stmt = $pdo->prepare("SELECT name FROM cta INNER JOIN compo ON cta.compo_id = compo.id WHERE cta.id = :id");
$stmt->execute([':id' => $id]);
$compo = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupère les personnes de la composition
$stmt = $pdo->prepare("SELECT p.person_number, p.role FROM persons p JOIN compo g ON p.compo_id = g.id WHERE g.id = :id");
$stmt->execute([':id' => $id]);
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Affiche la composition
echo "<h2>Composition : ".$compo['name']."</h2>";
echo "<ul>";
foreach ($persons as $person) {
    echo "<li>".$person['person_number']." : ".$person['role']."</li>";
}
echo "</ul>";

// Formulaire pour modifier les rôles
echo "<form method='post'>";
echo "<table>";
echo "<thead>";
echo "<tr>";
echo "<th>Numéro</th>";
echo "<th>Rôle</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";
foreach ($persons as $person) {
    echo "<tr>";
    echo "<td>".$person['person_number']."</td>";
    echo "<td><select name='roles[".$person['person_number']."]' required>";
    foreach ($roles as $role) {
        echo '<option value="' . $role['nom'] . '"' . (isset($person['role']) && $person['role'] == $role['nom'] ? ' selected' : '') . '>' . $role['nom'] . '</option>';
    }
    echo "</select></td>";
    echo "</tr>";
}
echo "</tbody>";
echo "</table>";
echo "<div style='text-align: center; margin-top: 20px;'>
    <button type='submit' class='btn'>Enregistrer les rôles</button>
</div>";
echo "</form>";


