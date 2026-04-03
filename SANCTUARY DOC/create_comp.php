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
    <h2 style="text-align: center;">Création d'une composition</h2>

    <form method="post" action="create_comp_role.php" style="text-align: center; margin-bottom: 20px;">
        <label for="compoName">Nom de la composition :</label>
        <input type="text" id="compoName" name="compoName" required>
        <br>
        <label for="numPeople">Nombre de personnes :</label>
        <input type="number" id="numPeople" name="numPeople" min="1" required>
        <button type="submit" class="btn">Générer la table</button>
    </form>
</body>
</html>