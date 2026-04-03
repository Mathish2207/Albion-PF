<?php
session_start();
if (isset($_SESSION['connected']) && $_SESSION['connected'] === true) {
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

// Requ te pour r cup rer les donn es
$sql = "
    SELECT c.id, c.nom, g.name
    FROM cta c
    JOIN compo g ON c.compo_id = g.id
    ORDER BY g.name, c.nom
";

$stmt = $pdo->query($sql);
$CTAs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CTAs</title>
    <style>
        table {
            width: 50%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        .btn {
            padding: 10px 20px;
            font-size: 16px;
            color: white;
            background-color: #4CAF50;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <div style="text-align: center">
        <h2>CTAs</h2>
        <table>
            <thead>
                <tr>
                    <th>Composition</th>
                    <th>CTA</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($CTAs as $CTA): ?>
                    <tr>
                        <td><?= htmlspecialchars($CTA['name']) ?></td>
                        <td><?= htmlspecialchars($CTA['nom']) ?></td>
                        <td>
                            <a href="view_comp_CTA.php?id=<?= $CTA['id'] ?>" class="btn">Voir</a>
                            <a href="delete_CTA.php?id=<?= $CTA['id'] ?>" class="btn" onclick="return confirm('Supprimer le CTA ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <button onclick="location.href='view_admin.php'" class="btn">Retour</button>
    <button onclick="location.href='create_CTA.php'" class="btn">Creer un CTA</button>
</body>
</html>
<?php
} else {
    header('Location: index.php');
    exit;
}
?>
