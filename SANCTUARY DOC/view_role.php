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
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM role WHERE grp='TANK' ORDER BY nom";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$TANK = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM role WHERE grp='SUPPORT' ORDER BY nom";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$SUPPORT = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM role WHERE grp='DPS' ORDER BY nom";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$DPS = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM role WHERE grp='HEAL' ORDER BY nom";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$HEAL = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM role WHERE grp='BM' ORDER BY nom";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$BM = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roles</title>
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
            margin: 10px;
            margin-top: 50px;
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
        <h2 style="text-align: center;">Roles</h2>
        <form action="process_role.php" method="post">
            <?php if(!empty($TANK)){ ?>
            <h2 style="text-align: center;">TANK</h2>
            <table>
                <thead>
                    <tr>
                        <th>Roles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($TANK as $role){ ?>
                    <tr>
                        <td><?= htmlspecialchars($role['nom']) ?></td>
                        <td style="width: 50%">
                            <a href="edit_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn">Modifier</a>
                            <a href="delete_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn" onclick="return confirm('Voulez-vous vraiment supprimer ce role ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <?php } if(!empty($SUPPORT)){ ?>
            <h2 style="text-align: center;">SUPPORT</h2>
            <table>
                <thead>
                    <tr>
                        <th>Roles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($SUPPORT as $role){ ?>
                    <tr>
                        <td><?= htmlspecialchars($role['nom']) ?></td>
                        <td style="width: 50%">
                            <a href="edit_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn">Modifier</a>
                            <a href="delete_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn" onclick="return confirm('Voulez-vous vraiment supprimer ce role ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <?php } if(!empty($DPS)){ ?>
            <h2 style="text-align: center;">DPS</h2>
            <table>
                <thead>
                    <tr>
                        <th>Roles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($DPS as $role){ ?>
                    <tr>
                        <td><?= htmlspecialchars($role['nom']) ?></td>
                        <td style="width: 50%">
                            <a href="edit_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn">Modifier</a>
                            <a href="delete_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn" onclick="return confirm('Voulez-vous vraiment supprimer ce role ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <?php } if(!empty($HEAL)){ ?>
            <h2 style="text-align: center;">HEAL</h2>
            <table>
                <thead>
                    <tr>
                        <th>Roles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($HEAL as $role){ ?>
                    <tr>
                        <td><?= htmlspecialchars($role['nom']) ?></td>
                        <td style="width: 50%">
                            <a href="edit_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn">Modifier</a>
                            <a href="delete_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn" onclick="return confirm('Voulez-vous vraiment supprimer ce role ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <?php } if(!empty($BM)){ ?>
            <h2 style="text-align: center;">BM</h2>
            <table>
                <thead>
                    <tr>
                        <th>Roles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($BM as $role){ ?>
                    <tr>
                        <td><?= htmlspecialchars($role['nom']) ?></td>
                        <td style="width: 50%">
                            <a href="edit_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn">Modifier</a>
                            <a href="delete_role.php?id=<?= htmlspecialchars($role['Id_role']) ?>" class="btn" onclick="return confirm('Voulez-vous vraiment supprimer ce role ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <?php } ?>
        </form>
    </div>
    <button onclick="location.href='view_admin.php'" class="btn">Retour</button>
    <button onclick="location.href='create_role.php'" class="btn">Creer un role</button>
</body>
</html>
<?php
} else {
    header('Location: index.php');
    exit;
}
?>

