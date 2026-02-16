<?php
session_start();
include 'includes/header.php';
include 'includes/db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: connexion.php');
    exit();
}

$userId = $_SESSION['user']['id'];
$user = null;

try {
    // Récupérer les informations de l'utilisateur et le chemin de la photo de profil
    $stmt = $pdo->prepare("SELECT name, email, profile_picture FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    $_SESSION['message'] = '<div class="alert alert-danger">Erreur lors de la récupération de votre profil.</div>';
    header('Location: index.php');
    exit();
}

if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h1 class="text-center mb-4">Mon profil</h1>
            <div class="text-center mb-4">
                <?php 
                // Chemin de la photo de profil, ou une image par défaut si aucune n'est définie
                $profile_pic = !empty($user['profile_picture']) ? $user['profile_picture'] : 'images/default_profile.jpg';
                ?>
                <img src="<?= htmlspecialchars($profile_pic) ?>" alt="Photo de profil" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Nom complet</label>
                <p class="form-control-plaintext"><?= htmlspecialchars($user['name']) ?></p>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Adresse e-mail</label>
                <p class="form-control-plaintext"><?= htmlspecialchars($user['email']) ?></p>
            </div>
            <div class="d-grid gap-2">
                <a href="modifier_profil.php" class="btn btn-primary btn-lg">Modifier le profil</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>