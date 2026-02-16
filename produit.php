<?php
session_start();
include 'includes/header.php';
include 'includes/db.php';

$productId = $_GET['id'] ?? null;
$product = null;

if ($productId) {
    try {
        // Préparer la requête pour récupérer le produit par son ID
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
    } catch (PDOException $e) {
        // Gérer l'erreur de base de données (pour le débogage)
        error_log("Erreur de base de données : " . $e->getMessage());
    }
}

if (!$product) {
    echo '<div class="alert alert-danger my-5" role="alert">Produit non trouvé.</div>';
    include 'includes/footer.php';
    exit();
}
?>

<div class="row">
    <div class="col-md-6">
        <img src="<?= htmlspecialchars($base_path . $product['image']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($product['name']) ?>">
    </div>
    <div class="col-md-6">
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <p class="lead"><?= htmlspecialchars($product['description']) ?></p>
        <p class="fs-4 fw-bold"><?= number_format($product['price'], 0, ',', ' ') ?> FCFA</p>
        
        <?php if ($product['stock'] > 0): ?>
            <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="btn btn-success btn-lg">
                <i class="fas fa-cart-plus"></i> Ajouter au panier
            </a>
            <span class="ms-3 badge bg-secondary"><?= $product['stock'] ?> en stock</span>
        <?php else: ?>
            <button class="btn btn-danger btn-lg disabled">Rupture de stock</button>
        <?php endif; ?>
        
        <hr>
        <h4>Avis des clients</h4>
        <div class="list-group">
            <div class="list-group-item">
                <p class="mb-1 fw-bold">Un client satisfait</p>
                <small class="text-muted">Acheté le 15/08/2025</small>
                <p class="mb-1">Ce produit est excellent, je le recommande !</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>