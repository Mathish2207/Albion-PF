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

// Requête pour récupérer les données
$sql = "
    SELECT id, name
    FROM compo
    ORDER BY name
";

$stmt = $pdo->query($sql);
$compositions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Composition de la Compo</title>
    <style>
        body {
            background-image: url("images/logo_sanctuary_8.png");
            background-position: center top;
            text-align: center;
            margin-top: 150px;
            font-family: 'Dancing Script', cursive;
            text-shadow: 2px 2px 3px white;
            font-size: 25px;
        }
        table {
            margin: 15px ;
            border-collapse: collapse;
            display: inline-block;
        }
        table, th, td {
            background-color: black;
            opacity: 0.9;
            color: white;
            border: 1px solid #ccc;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        .btn {
            padding: 10px 20px;
            font-size: 30px;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            border: 2px solid #ccc;
            background-color: black;
            opacity: 0.75;
        }
        input{
            background-color: black;
            opacity: 0.75;
            color: white;
            border-radius: 5px;
            margin: 10px;
            border: 2px solid #ccc;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 style="text-align: center;">Composition des Groupes</h2>

    <table>
        <thead>
            <tr>
                <th>Nom de la composition</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($compositions as $composition): ?>
                <tr>
                    <td><?php echo htmlspecialchars($composition['name']); ?></td>
                    <td>
                        <button class="btn" onclick="location.href='view_compo.php?id=<?php echo $composition['id']; ?>'">Voir</button>
                        <button class="btn" onclick="location.href='edit_composition.php?id=<?php echo $composition['id']; ?>'">Modifier</button>
                        <button class="btn" onclick="location.href='delete_composition.php?id=<?php echo $composition['id']; ?>'">Supprimer</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<button onclick="location.href='view_admin.php'" class="btn">Retour</button>
<button onclick="location.href='create_comp.php'" class="btn">Creer une compo</button>
</body>
</html>

<?php
} else {
    header('Location: index.php');
    exit;
}
?>
