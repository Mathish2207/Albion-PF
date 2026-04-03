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
// R cup ration des CTAs
$stmt = $pdo->query("SELECT id, nom FROM cta ORDER BY nom");
$CTAs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignation des rôles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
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
    <form action='view_pf_CTA.php' method='post'>
        <select name='id_cta' required>
            <option value=''>Choisissez un CTA</option>
            <?php
            foreach ($CTAs as $CTA) { ?>
                <option value="<?= htmlspecialchars($CTA['id']) ?>"><?= htmlspecialchars($CTA['nom']) ?></option>
                <?php } ?>
        </select>
        <br>
        <button type='submit' class="btn">Sélectionner</button>
    </form>
    <button onclick="location.href='index.php'" class="btn">Retour</button>
</body>
</html>