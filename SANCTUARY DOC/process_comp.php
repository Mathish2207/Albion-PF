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

// Traitement de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $compoName = $_POST['compoName'] ?? '';
    $numPeople = (int)($_POST['numPeople'] ?? 0);
    $roles = $_POST['roles'] ?? [];
    var_dump($roles);

    try {
        // Crée la composition
        $stmt = $pdo->prepare("INSERT INTO compo (name) VALUES (:name)");
        $stmt->execute([':name' => $compoName]);
        $groupId = $pdo->lastInsertId();
        // Insère chaque personne avec son rôle
        $stmt = $pdo->prepare("INSERT INTO persons (compo_id, person_number, role) VALUES (:compo_id, :person_number, :role)");
        foreach ($roles as $num => $role) {
            $stmt->execute([
                ':compo_id' => $groupId,
                ':person_number' => $num,
                ':role' => htmlspecialchars($role) // Empêche l'injection XSS
            ]);
        }

        echo "Rôles enregistrés avec succès pour la compo \"$compoName\" ID : $groupId.";
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            echo "Erreur lors de l'enregistrement des rôles : La composition n'existe pas";
        } elseif ($e->getCode() === 'HY093') {
            echo "Erreur lors de l'enregistrement des rôles : Le nombre de paramètres ne correspond pas au nombre de jetons, vérifiez que le nombre de rôles correspond au nombre de personnes demandé";
        } else {
            echo "Erreur lors de l'enregistrement des rôles : " . $e->getMessage();
        }
    }

}
?>