<?php
session_start();
include 'includes/db.php';

// Redirection si la page n'est pas appelée via un formulaire POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: inscription.php');
    exit();
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'client';

// 1. Validation des données
if (empty($name) || empty($email) || empty($password)) {
    $_SESSION['message'] = '<div class="alert alert-danger">Veuillez remplir tous les champs.</div>';
    header('Location: inscription.php');
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['message'] = '<div class="alert alert-danger">L\'adresse e-mail n\'est pas valide.</div>';
    header('Location: inscription.php');
    exit();
}

// 2. Vérifier si l'adresse e-mail existe déjà
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['message'] = '<div class="alert alert-danger">Cette adresse e-mail est déjà utilisée.</div>';
        header('Location: inscription.php');
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['message'] = '<div class="alert alert-danger">Une erreur est survenue lors de la vérification de l\'e-mail.</div>';
    header('Location: inscription.php');
    exit();
}

// 3. Hachage du mot de passe
// C'est l'étape la plus importante pour la sécurité !
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 4. Enregistrement de l'utilisateur dans la base de données
try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $hashed_password, $role]);
    
    // Récupérer l'ID de l'utilisateur nouvellement inscrit pour l'authentifier directement
    $userId = $pdo->lastInsertId();

    // Authentifier l'utilisateur directement après l'inscription
    $_SESSION['user'] = [
        'id' => $userId,
        'name' => $name,
        'email' => $email,
        'role' => $role
    ];

    $_SESSION['message'] = '<div class="alert alert-success">Inscription réussie ! Bienvenue sur SAPANI.</div>';
    
    // Redirection vers le tableau de bord ou l'accueil
    if ($role === 'producteur') {
        header('Location: producteur/dashboard.php');
    } else {
        header('Location: catalogue.php');
    }
    exit();

} catch (PDOException $e) {
    $_SESSION['message'] = '<div class="alert alert-danger">Une erreur est survenue lors de l\'inscription.</div>';
    header('Location: inscription.php');
    exit();
}