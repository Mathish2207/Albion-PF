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
// R cup re l'ID du r le   modifier
$id = (int)$_GET['id'];

// R cup re le r le
$stmt = $pdo->prepare("SELECT nom FROM role WHERE id_role = :id");
$stmt->execute([':id' => $id]);
$role = $stmt->fetch(PDO::FETCH_ASSOC);

// Traitement de la soumission du formulaire
if (!empty($_POST)) {
    $stmt = $pdo->prepare("UPDATE role SET nom = :nom WHERE id_role = :id");
    $stmt->execute([
        ':nom' => $_POST['nom'],
        ':id' => $id
    ]);
    header('Location: view_role.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un role</title>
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
        select, input{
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
    <h1>Modifier le role : <?= htmlspecialchars($role['nom']) ?></h1>
    <form action="" method="post">
        <label for="nom">Nouveau nom :</label>
        <input type="text" id="nom" name="nom" required>
        <br>
        <button type="submit" class="btn">Modifier</button>
    </form>
    <button onclick="location.href='view_role.php'" class="btn">Retour</button>
</body>
</html>