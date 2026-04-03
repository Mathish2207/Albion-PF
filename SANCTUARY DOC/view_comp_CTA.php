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
$id = (int)$_GET['id'];

// Récupère la composition du CTA
$stmt = $pdo->prepare("SELECT g.name AS compo_name, c.nom AS cta_nom, c.compo_id
    FROM cta c
    JOIN compo g ON c.compo_id = g.id
    WHERE c.id = :id");
$stmt->execute([':id' => $id]);
$compo = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupère les inscrits au CTA
$inscrits = [];
try {
    $stmt = $pdo->prepare("SELECT pseudo, joue FROM inscription WHERE cta_id = :id");
    $stmt->execute([':id' => $id]);
    $inscrits = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    if ($e->getCode() === '42S02') {
        // La table 'inscrit' n'existe pas, on ignore l'erreur
    } else {
        throw $e;
    }
}

// Récupère les données de la table pf avec l'id du cta
$stmt = $pdo->prepare("SELECT role, personne FROM pf WHERE cta_id = :id");
$stmt->execute([':id' => $id]);
$pf = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Présentation des données
echo "<h2>Composition du CTA</h2>";
echo "<p>Composition : " . htmlspecialchars($compo['compo_name']) . "</p>";
echo "<p>CTA : " . htmlspecialchars($compo['cta_nom']) . "</p>";
echo "<h3>Personnes</h3>";
echo "<form method='post' action='process_comp_CTA.php'>";
echo "<input type='hidden' name='cta_id' value='" . $id . "'>";
echo "<table style='table-layout: fixed'>";
echo "<tr><th style='width: 50%'>Role</th><th style='width: 50%'>Inscrit</th></tr>";

// Récupération et tri des rôles
$stmt = $pdo->prepare("SELECT p.person_number, p.role, r.id_role
    FROM persons p
    JOIN compo g ON p.compo_id = g.id
    JOIN role r ON p.role = r.nom
    WHERE g.id = :id
    ORDER BY r.id_role ASC");
$stmt->execute([':id' => $compo['compo_id']]);

$t = 0;
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $person) {
    echo "<tr>";
    echo "<td style='word-wrap: break-word'><input type='hidden' name='role_id[]' value='" . htmlspecialchars($person['id_role']) . "'>" . htmlspecialchars($person['role']) . "</td>";
    echo "<td style='word-wrap: break-word'>";
    echo "<select name='inscrits[]' style='width: 100%'>";
    if (!empty($pf) && $pf[$t]['personne'] != ' ') {
        echo "<option value='" . htmlspecialchars($pf[$t]['personne']) . "'>" . htmlspecialchars($pf[$t]['personne']) . "</option>";
        echo "<option value=''></option>";
    } else {
        echo "<option value=''></option>";
    }
    $t++;
    foreach ($inscrits as $inscrit) {
        if (strpos($inscrit['joue'], $person['id_role']) !== false) {
            echo "<option value='" . htmlspecialchars($inscrit['pseudo']) . "'>" . htmlspecialchars($inscrit['pseudo']) . "</option>";
        }
    }
    echo "</select>";
    echo "</td>";
    echo "</tr>";
}
echo "</table>";
echo "<input type='hidden' name='cta_id' value='" . $id . "'>";
echo "<button type='submit'>Enregistrer</button>";
echo "</form>";
?>

<button onclick="location.href='view_CTA.php'" class="btn">Retour</button>
