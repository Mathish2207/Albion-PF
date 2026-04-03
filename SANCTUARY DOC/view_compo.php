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
// Récupère l'ID de la composition
$id = (int)$_GET['id'];

// Récupère la composition
$stmt = $pdo->prepare("SELECT * FROM compo WHERE id = :id");
$stmt->execute([':id' => $id]);
$compo = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupère les personnes de la composition
$stmt = $pdo->prepare("SELECT COUNT(*) AS nb
    FROM persons p
    JOIN compo g ON p.compo_id = g.id
    WHERE g.id = :id");
$stmt->execute([':id' => $id]);
$nb = $stmt->fetchColumn();

// Récupère les personnes de la composition
$stmt = $pdo->prepare("SELECT p.person_number, p.role
    FROM persons p
    JOIN compo g ON p.compo_id = g.id
    WHERE g.id = :id");
$stmt->execute([':id' => $id]);
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);
$PF = 0;
$nbpers = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignation des rôles</title>
    <style>
        body {
            background-image: url("images/logo_sanctuary_8.png");
            background-position: center top;
            text-align: center;
            margin-top: 50px;
            font-family: 'Dancing Script', cursive;
            text-shadow: 2px 2px 3px white;
            font-size: 25px;
        }
        table {
            margin: 15px ;
            border-collapse: collapse;
            display: inline-block;
        }
        td {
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
    <h2>Composition : <?php echo htmlspecialchars($compo['name'], ENT_QUOTES); ?></h2>
    <?php $nbLines = (int)ceil($nb / 20);
    for ($i = 0; $i < $nbLines; $i++): 
        $PF++;?>
        <table>
            <thead>
                <tr>
                    <th><h2>PF <?php echo $PF ;?></h2></th>
                </tr>
            </thead>
            <tbody>
            <?php for ($j = 0; $j < 20 && $i * 20 + $j < $nb; $j++): ?>
                <?php $person = $persons[$i * 20 + $j] ?? null;
                if ($person): ?>
                <tr>
                    <td><?php echo htmlspecialchars($person['role'], ENT_QUOTES) ?></td>
                </tr>
                <?php endif; ?>
                <?php endfor; ?>    
            </tbody>
        </table>
        <?php endfor; ?>
    <?php $nb = $nb - $nbpers;
    $nbpers = 0;?>
    <button onclick="location.href='view_composition.php'" class="btn">Retour</button>
</body>
</html>
