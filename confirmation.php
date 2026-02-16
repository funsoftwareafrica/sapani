<?php
session_start();
include 'includes/header.php';
include 'includes/db.php';

$orderId = intval($_GET['order_id'] ?? 0);
?>

<div class="container my-5 text-center">
    <div class="card p-5 shadow-sm">
        <div class="card-body">
            <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
            <h1 class="card-title mt-4 text-success">Commande réussie !</h1>
            <p class="lead">Votre commande a été passée avec succès. Merci pour votre achat !</p>
            <?php if ($orderId > 0): ?>
                <p class="fw-bold">Numéro de votre commande : #<?= htmlspecialchars($orderId) ?></p>
            <?php endif; ?>
            <hr>
            <a href="index.php" class="btn btn-primary mt-3">Retour à l'accueil</a>
            <a href="voir_commandes.php" class="btn btn-secondary mt-3">Voir mes commandes</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>