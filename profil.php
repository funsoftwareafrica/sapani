<?php
session_start();
include 'includes/header.php';
include 'includes/db.php';

// Vérifier si l'utilisateur est connecté, sinon le rediriger vers la page de connexion
if (!isset($_SESSION['user'])) {
    header('Location: connexion.php');
    exit();
}

$userId = $_SESSION['user']['id'];
$user = null;
$message = '';

try {
    // Récupérer les informations de l'utilisateur
    $stmt = $pdo->prepare("SELECT name, email, profile_picture FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        // Gérer le cas où l'utilisateur n'est pas trouvé dans la base de données
        throw new Exception("Utilisateur non trouvé.");
    }

} catch (PDOException $e) {
    // Gérer les erreurs de base de données
    $message = '<div class="alert alert-danger">Erreur lors de la récupération de votre profil : ' . $e->getMessage() . '</div>';
    header('Location: index.php');
    exit();
} catch (Exception $e) {
    // Gérer d'autres types d'erreurs
    $message = '<div class="alert alert-danger">' . $e->getMessage() . '</div>';
    header('Location: index.php');
    exit();
}

// Afficher le message de session s'il y en a un
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h1 class="text-center mb-4">Mon profil</h1>
            <form action="traitement_profil.php" method="post" enctype="multipart/form-data">
                <div class="text-center mb-4">
                    <?php 
                    // Chemin de la photo de profil, ou une image par défaut
                    $profile_pic = !empty($user['profile_picture']) && file_exists($user['profile_picture']) ? $user['profile_picture'] : 'images/default_profile.jpg';
                    ?>
                    <img src="<?= htmlspecialchars($profile_pic) ?>" alt="Photo de profil" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                </div>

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
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>