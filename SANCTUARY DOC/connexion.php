<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        body {
            background-image: url("images/logo_sanctuary_8.png");
            background-position: center top;
            text-align: center;
            margin-top: 100px;
            font-family: 'Dancing Script', cursive;
            text-shadow: 2px 2px 3px white;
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
            font-size: 25px;
            border: 2px solid #ccc;
        }
        label{
            font-size: 25px;
        }
    </style>
</head>
<body>
    <form action="process_connexion.php" method="post">
        <label for="pseudo">Pseudo</label>
        <input type="text" id="pseudo" name="pseudo" required>
        <br>
        <label for="pass">Mot de passe</label>
        <input type="password" id="pass" name="pass" required>
        <br>
        <button type="submit" class="btn">Se connecter</button>
    </form>
    <button onclick="location.href='index.php'" class="btn">Retour</button>
</body>
</html>
