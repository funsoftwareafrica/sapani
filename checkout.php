<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

// Rediriger si le panier est vide ou si l'utilisateur n'est pas connecté
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: panier.php');
    exit();
}
if (!isset($_SESSION['user'])) {
    header('Location: connexion.php');
    exit();
}

$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Traitement du formulaire de paiement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    try {
        // Début de la transaction
        $pdo->beginTransaction();

        // 1. Insérer la commande dans la table `orders`
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'En attente')");
        $stmt->execute([$_SESSION['user']['id'], $total]);
        $orderId = $pdo->lastInsertId();

        // 2. Insérer chaque article du panier dans la table `order_items` et mettre à jour le stock
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

        foreach ($cart as $productId => $item) {
            $stmt_item->execute([$orderId, $productId, $item['quantity'], $item['price']]);
            $stmt_stock->execute([$item['quantity'], $productId, $item['quantity']]);
        }

        // 3. Valider la transaction
        $pdo->commit();

        // 4. Vider le panier de la session
        unset($_SESSION['cart']);

        // Rediriger vers la page de confirmation
        header('Location: confirmation.php?order_id=' . $orderId);
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack(); // Annuler toutes les opérations en cas d'erreur
        $message = '<div class="alert alert-danger my-3">Erreur lors du traitement de votre commande. Veuillez réessayer.</div>';
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Finaliser votre commande</h1>
    <?php if (isset($message)) echo $message; ?>

    <div class="row">
        <div class="col-md-7">
            <div class="card p-4 shadow-sm mb-4">
                <h2 class="card-title">Récapitulatif du Panier</h2>
                <ul class="list-group list-group-flush">
                    <?php foreach ($cart as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?= htmlspecialchars($item['name']) ?> (x<?= htmlspecialchars($item['quantity']) ?>)</span>
                            <span class="fw-bold"><?= number_format($item['price'] * $item['quantity'], 0, ',', ' ') ?> FCFA</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <h4 class="mb-0">Total :</h4>
                    <h4 class="mb-0 fw-bold"><?= number_format($total, 0, ',', ' ') ?> FCFA</h4>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card p-4 shadow-sm">
                <h2 class="card-title">Informations de livraison</h2>
                <form action="checkout.php" method="POST">
                    <p class="text-muted">Vos informations de profil seront utilisées pour la livraison.</p>
                    <div class="alert alert-info" role="alert">
                        <strong>Nom :</strong> <?= htmlspecialchars($_SESSION['user']['name']) ?><br>
                        <strong>Email :</strong> <?= htmlspecialchars($_SESSION['user']['email']) ?>
                    </div>
                    
                    <button type="submit" name="place_order" class="btn btn-success btn-lg w-100">
                        Confirmer et payer
                    </button>
                    <small class="d-block text-center mt-2">Paiement sécurisé par carte de crédit ou mobile money.</small>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>