
<?php

require_once __DIR__ . '/config/database.php';

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'email n'est pas valide.";
    }

    if (strlen($mdp) < 8) {
        $erreurs[] = '8 caractères minimum.';
    }

    if (empty($erreurs)) {

        try {

            $sql = "INSERT INTO users (name, email, password)
                    VALUES (:nom, :email, :mdp)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'nom' => $nom,
                'email' => $email,
                'mdp' => password_hash($mdp, PASSWORD_DEFAULT)
            ]);

            header('Location: login.php');
            exit;

        } catch (PDOException $e) {

            if ($e->errorInfo[1] == 1062) {
                $erreurs[] = 'Cet email est déjà utilisé.';
            } else {
                $erreurs[] = 'Une erreur est survenue.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | SkillNest</title>
</head>
<body>

    <h1>Create your SkillNest account</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <p style="color:red;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endforeach; ?>

    <form method="POST" action="register.php">

        <label>Name</label>
        <input type="text" name="nom" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="mdp" minlength="8" required>

        <button type="submit">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</body>
</html>
