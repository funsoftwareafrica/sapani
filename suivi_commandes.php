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
$orders = [];
$message = '';

try {
    // Sélectionner les commandes de l'utilisateur connecté
    $stmt = $pdo->prepare("SELECT o.id, o.total_amount, o.order_date FROM orders o WHERE o.user_id = ? ORDER BY o.order_date DESC");
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $message = '<div class="alert alert-danger" role="alert">Erreur de chargement de vos commandes.</div>';
}
?>

<div class="container my-5">
    <h1 class="text-center">Suivi de mes commandes</h1>
    <p class="text-center lead">Retrouvez ici l'historique de vos achats.</p>

    <?php if ($message) echo $message; ?>

    <table class="table table-striped table-hover mt-4">
        <thead>
            <tr>
                <th>ID Commande</th>
                <th>Montant total</th>
                <th>Date de commande</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="4" class="text-center">Vous n'avez pas encore passé de commande.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['id']) ?></td>
                        <td><?= number_format($order['total_amount'], 0, ',', ' ') ?> FCFA</td>
                        <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($order['order_date']))) ?></td>
                        <td>
                            <a href="detail_commande.php?id=<?= htmlspecialchars($order['id']) ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Détails
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>