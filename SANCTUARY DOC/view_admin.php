<?php
session_start();
if (isset($_SESSION['connected']) && $_SESSION['connected'] === true) {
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
            font-family: 'Dancing Script', cursive;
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
    </style>
</head>
    <body>
        <div style="display: flex;  justify-content: center; margin-top: 20px;">
            <a href="#" onclick="return confirm('Êtes-vous sur de vouloir vous déconnecter ?') ? location.href='deconnexion.php' : false;"><img src="images/SANCTUARY.png" style="width: 50%; cursor: pointer; display: block; margin: 0 auto;" alt="Image du logo du site"></a>
        </div>
        <div style="display: flex; flex-direction: column; align-items: center; margin-top: 20px;">
            <button onclick="location.href='view_role.php'" class="btn">Voir les roles</button>

            <button onclick="location.href='view_composition.php'" class="btn">Voir les compo</button>
            
            <button onclick="location.href='view_CTA.php'" class="btn">Voir les CTA</button>
        </div>
    </body>
</html>
    <?php
} else {
    header('Location: index.php');
    exit;
}
?>
