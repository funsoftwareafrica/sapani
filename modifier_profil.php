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
    // Gérer l'erreur de base de données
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
            <h1 class="text-center mb-4">Modifier mon profil</h1>
            <div class="text-center mb-4">
                <?php
                // Chemin de la photo de profil, ou une image par défaut si aucune n'est définie
                $profile_pic = !empty($user['profile_picture']) ? $user['profile_picture'] : 'images/default_profile.jpg';
                ?>
                <img src="<?= htmlspecialchars($profile_pic) ?>" alt="Photo de profil" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
            </div>

            <form action="traitement_profil.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="profile_picture" class="form-label">Changer de photo de profil (facultatif)</label>
                    <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/*">
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Nom complet</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Nouveau mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password">
                    <div class="form-text">Laissez ce champ vide si vous ne souhaitez pas changer de mot de passe.</div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">Mettre à jour le profil</button>
                    <a href="voir_profil.php" class="btn btn-secondary btn-lg">Voir mon profil</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>