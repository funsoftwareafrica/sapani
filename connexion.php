<?php
session_start();
include 'includes/db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = '<div class="alert alert-danger" role="alert">Veuillez remplir tous les champs.</div>';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Vérification du mot de passe (sans hachage, comme demandé)
            if ($user && $password === $user['password']) {
                $_SESSION['user'] = $user;
                header('Location: index.php');
                exit();
            } else {
                $message = '<div class="alert alert-danger" role="alert">Adresse e-mail ou mot de passe incorrect.</div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger" role="alert">Une erreur est survenue lors de la connexion.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Styles personnalisés pour le logo de la page de connexion */
        .login-logo {
            width: 150px; /* Taille du logo */
            height: auto;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="images/logo.jpg" alt="Logo SAPANI" style="height: 80px;">
            </a>
        </div>
    </nav>
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 shadow-sm text-center">
                    <img src="images/logo.jpg" alt="Logo SAPANI" class="login-logo mx-auto d-block">
                    <h2 class="mb-4">Se connecter</h2>
                    <?php echo $message; ?>
                    <form action="connexion.php" method="post">
                        <div class="mb-3 input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Adresse e-mail" required>
                        </div>
                        <div class="mb-3 input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mt-3">
                            <i class="fas fa-sign-in-alt"></i> Se connecter
                        </button>
                    </form>
                    <div class="mt-3">
                        <p class="text-muted">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>