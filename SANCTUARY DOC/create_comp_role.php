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
$stmt = $pdo->prepare("SELECT nom FROM role");
$stmt->execute();
$roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
$compoName = $_REQUEST['compoName']; ?>

<h1>Assignation des rôles pour la composition « <?= $compoName ?> »</h1>

<?php
$numPeople = $_REQUEST['numPeople'];
if ($numPeople > 0): ?>
    <form method="post" action="process_comp.php">
        <input type="hidden" name="numPeople" value="<?= $numPeople ?>">
        <input type="hidden" name="compoName" value="<?= $compoName ?>">
        <?php $nbLines = (int)ceil($numPeople / 20);
        for ($i = 0; $i < $nbLines; $i++): ?>
            <table>
                <thead>
                    <tr>
                        <th>Rôle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($j = 0; $j < 20 && $i * 20 + $j < $numPeople; $j++): ?>
                        <tr>
                            <td>
                                <select name="roles[<?= $i * 20 + $j + 1 ?>]" required>
                                <option value=""></option>
                                <?php
                                foreach ($roles as $role) {
                                    echo '<option value="' . $role['nom'] . '">' . $role['nom'] . '</option>';
                                }
                                ?>
                                </select>
                            </td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        <?php endfor; ?>
        <div style="text-align: center; margin-top: 20px;">
            <button type="submit" class="btn">Enregistrer les rôles</button>
        </div>
    </form>
<?php endif; 

