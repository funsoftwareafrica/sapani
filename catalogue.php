<?php
session_start();
include 'includes/header.php';
include 'includes/db.php';

$search_query = $_GET['search'] ?? '';
$products = [];
$message = '';

try {
    if (!empty($search_query)) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
        $stmt->execute(["%$search_query%", "%$search_query%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    }
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $message = '<div class="alert alert-danger" role="alert">Erreur de chargement des produits.</div>';
    $products = [];
}
?>

<h1 class="text-center mb-4">Notre Catalogue de Produits</h1>

<?php if (isset($message)) echo $message; ?>

<div class="row row-cols-1 row-cols-md-3 g-4">
    <?php if (empty($products)): ?>
        <p class="text-center">Aucun produit ne correspond à votre recherche ou aucun produit n'est disponible pour le moment.</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($product['description']) ?></p>
                    <p class="fw-bold"><?= number_format($product['price'], 2) ?> FCFA</p>
                    
                    <?php if ($product['stock'] > 0): ?>
                        <form action="panier.php" method="POST">
                            <input type="hidden" name="action" value="ajouter">
                            <div class="input-group mb-3">
                                <span class="input-group-text">Quantité</span>
                                <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="form-control" style="width: 80px;">
                            </div>
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-shopping-cart"></i> Ajouter au panier
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-danger disabled">Rupture de stock</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>