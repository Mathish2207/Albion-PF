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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création d'un CTA</title>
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
<h2 style="text-align: center;">Création d'un CTA</h2>
<form action="process_CTA.php" method="post">
    <label for="nom">Nom du CTA :</label>
    <input type="text" id="nom" name="nom" required>
    <label for="compo">Composition :</label>
    <select name="compo" id="compo" required>
    <option value=""></option>
    <?php
        $stmt = $pdo->query("SELECT * FROM compo");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $compo) {
            echo '<option value="' . $compo['id'] . '">' . $compo['name'] . '</option>';
        }
    ?>
    </select>
    <button type="submit" class="btn">Enregistrer le CTA</button>
</form>
<button onclick="location.href='view_CTA.php'" class="btn">Retour</button>
