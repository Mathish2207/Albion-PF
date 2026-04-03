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
    <title>Assignation des rôles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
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
            margin: 10px;
        }
        select, input{
            background-color: black;
            opacity: 0.75;
            color: white;
            border-radius: 5px;
            margin: 10px;
            border: 2px solid #ccc;
        }
        label, legend {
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
    </style>
</head>
<body>
    <h1>Inscription</h1>
    <form action="process_inscription.php" method="post">

        <label for="cta">CTA</label>
        <select id="cta" name="cta" required>
            <option value="">Choisissez un CTA</option>
            <?php
            $stmt = $pdo->prepare("SELECT id, nom FROM cta");
            $stmt->execute();
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $cta) {
                echo "<option value=\"{$cta['id']}\">{$cta['nom']}</option>";
            }
            ?>
        </select>

        <br>
        <br>
        <label for="pseudo">Pseudo</label>
        <input type="text" id="pseudo" name="pseudo" required>
        <br>
        <?php if(!empty($TANK)){ ?>
        <fieldset>
            <legend>TANK :</legend>
            <table>
                <tbody>
                <?php
                foreach ($TANK as $role) {
                    echo '<td><input type="checkbox" class="role" name="role[]" value="' . $role['Id_role'] . '">' . $role['nom'] . '</td>';
                }
                ?>
                </tbody>
            </table>
        </fieldset>
        <?php } ?>
        <?php if(!empty($SUPPORT)){ ?>
        <fieldset>
            <legend>SUPPORT :</legend>
            <table>
                <tbody>
            <?php
            foreach ($SUPPORT as $role) {
                echo '<td><input type="checkbox" class="role" name="role[]" value="' . $role['Id_role'] . '">' . $role['nom'] . '</td>';
            }
            ?>
                </tbody>
            </table>
        </fieldset>
        <?php } ?>
        <?php if(!empty($DPS)){ ?>
        <fieldset>
            <legend>DPS :</legend>
            <table>
                <tbody>
            <?php
            foreach ($DPS as $role) {
                echo '<td><input type="checkbox" class="role" name="role[]" value="' . $role['Id_role'] . '">' . $role['nom'] . '</td>';
            }
            ?>
                </tbody>
            </table>
        </fieldset>
        <?php } ?>
        <?php if(!empty($HEAL)){ ?>
        <fieldset>
            <legend>HEAL :</legend>
            <table>
                <tbody>
            <?php
            foreach ($HEAL as $role) {
                echo '<td><input type="checkbox" class="role" name="role[]" value="' . $role['Id_role'] . '">' . $role['nom'] . '</td>';
            }
            ?>
                </tbody>
            </table>
        </fieldset>
        <?php } ?>
        <?php if(!empty($BM)){ ?>
        <fieldset>
            <legend>BM :</legend>
            <table>
                <tbody>
            <?php
            foreach ($BM as $role) {
                echo '<td><input type="checkbox" class="role" name="role[]" value="' . $role['Id_role'] . '">' . $role['nom'] . '</td>';
            }
            ?>
                </tbody>
            </table>
        </fieldset>
        <?php } ?>
        <button type="submit" class="btn" >S'inscrire</button>
    </form>
    <br><br>
    <button onclick="location.href='index.php'" class="btn">Retour</button>
</body>
</html>

