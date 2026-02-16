<?php
session_start();
include 'includes/header.php';

// Si l'utilisateur est déjà connecté, le rediriger vers l'accueil
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

// Afficher un message de la session s'il existe (par exemple, après une erreur)
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-4 text-center">
            <img src="images/logo.jpg" alt="Logo SAPANI" class="login-logo mx-auto d-block mb-3" style="width: 150px; height: auto;">
            <h1 class="text-center mb-4">Créer un compte</h1>
            <form action="traitement_inscription.php" method="post">
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Nom complet" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Adresse e-mail" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                    <select class="form-select" id="role" name="role" required>
                        <option value="client" selected>Client</option>
                        <option value="producteur">Producteur</option>
                    </select>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-user-plus"></i> S'inscrire
                    </button>
                </div>
            </form>
            <div class="text-center mt-3">
                <a href="connexion.php">Vous avez déjà un compte ? Connectez-vous !</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>