<?php
session_start();
include 'includes/db.php';

// Redirection si la page n'est pas appelée via un formulaire POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: connexion.php');
    exit();
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Vérifier que les champs ne sont pas vides
if (empty($email) || empty($password)) {
    $_SESSION['message'] = '<div class="alert alert-danger">Veuillez remplir tous les champs.</div>';
    header('Location: connexion.php');
    exit();
}

try {
    // Préparer la requête pour trouver l'utilisateur par son email
    $stmt = $pdo->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Vérifier si l'utilisateur existe et si le mot de passe est correct
    if ($user && password_verify($password, $user['password'])) {
        // Authentification réussie, enregistrer les informations de l'utilisateur en session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        
        $_SESSION['message'] = '<div class="alert alert-success">Connexion réussie !</div>';

        // Rediriger l'utilisateur en fonction de son rôle
        switch ($user['role']) {
            case 'admin':
                header('Location: admin/dashboard.php');
                break;
            case 'producteur':
                header('Location: producteur/dashboard.php');
                break;
            case 'client':
            default:
                header('Location: catalogue.php');
                break;
        }
        exit();
    } else {
        // Échec de l'authentification
        $_SESSION['message'] = '<div class="alert alert-danger">Adresse e-mail ou mot de passe incorrect.</div>';
        header('Location: connexion.php');
        exit();
    }
} catch (PDOException $e) {
    // Gérer l'erreur de connexion à la base de données
    $_SESSION['message'] = '<div class="alert alert-danger">Une erreur est survenue lors de la connexion.</div>';
    header('Location: connexion.php');
    exit();
}