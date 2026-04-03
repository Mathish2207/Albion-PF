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
    <h2 style="text-align: center;">Création d'un role</h2>
    <form action="process_role.php" method="post">
        <label for="roleName">Nom du rôle :</label>
        <input type="text" id="roleName" name="roleName" required>
        <br>
        <select name="roleGrp" required>
            <option value="TANK">TANK</option>
            <option value="SUPPORT">SUPPORT</option>
            <option value="DPS">DPS</option>
            <option value="HEAL">HEAL</option>
            <option value="BM">BM</option>
        </select>
        <br>
        <button type="submit" class="btn">Enregistrer le rôle</button>
    </form>
    <button onclick="location.href='view_role.php'" class="btn">Retour</button>
</body>
</html>