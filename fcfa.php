<?php
session_start();
include 'includes/header.php';
include 'includes/db.php';

$productId = $_GET['id'] ?? null;
$product = null;
$reviews = [];
$message = '';

if ($productId) {
    try {
        // Récupérer le produit
        $stmt_product = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt_product->execute([$productId]);
        $product = $stmt_product->fetch();

        // Si le produit existe, récupérer ses avis
        if ($product) {
            $stmt_reviews = $pdo->prepare("SELECT pr.*, u.name FROM product_reviews pr JOIN users u ON pr.user_id = u.id WHERE pr.product_id = ? ORDER BY pr.created_at DESC");
            $stmt_reviews->execute([$productId]);
            $reviews = $stmt_reviews->fetchAll();
        }
        // Calculer la note moyenne et le nombre total d'avis en une seule requête
            $stmt_stats = $pdo->prepare("SELECT AVG(rating) AS average_rating, COUNT(id) AS review_count FROM product_reviews WHERE product_id = ?");
            $stmt_stats->execute([$productId]);
            $stats = $stmt_stats->fetch();

            $average_rating = $stats['average_rating'] ? round($stats['average_rating'], 1) : 0;
            $review_count = $stats['review_count'];

    } catch (PDOException $e) {
        $message = '<div class="alert alert-danger my-5" role="alert">Erreur de base de données.</div>';
    }
    if (!$product) {
    echo '<div class="alert alert-danger my-5" role="alert">Produit non trouvé.</div>';
    include 'includes/footer.php';
    exit();
}
}

// Traitement du formulaire d'avis
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    if (isset($_SESSION['user']) && $product) {
        $userId = $_SESSION['user']['id'];
        $rating = intval($_POST['rating']);
        $comment = trim($_POST['comment']);

        if ($rating >= 1 && $rating <= 5) {
            try {
                // Insérer l'avis dans la base de données
                $stmt = $pdo->prepare("INSERT INTO product_reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
                $stmt->execute([$productId, $userId, $rating, $comment]);
                
                $message = '<div class="alert alert-success my-3" role="alert">Merci pour votre avis !</div>';
                // Recharger la page pour afficher le nouvel avis
                header("Location: fcfa.php?id=" . $productId . "&message=success");
                exit();
            } catch (PDOException $e) {
                $message = '<div class="alert alert-danger my-3" role="alert">Erreur lors de l\'enregistrement de votre avis.</div>';
            }
        } else {
            $message = '<div class="alert alert-warning my-3" role="alert">Veuillez choisir une note entre 1 et 5.</div>';
        }
    } else {
        $message = '<div class="alert alert-warning my-3" role="alert">Vous devez être connecté pour laisser un avis.</div>';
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
        
        <div class="d-flex align-items-center mb-3">
            <div class="text-warning me-2">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?php if ($average_rating >= $i): ?>
                        <i class="fas fa-star"></i>
                    <?php elseif ($average_rating > $i - 1): ?>
                        <i class="fas fa-star-half-alt"></i>
                    <?php else: ?>
                        <i class="far fa-star"></i>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
            <span class="text-muted">
                <?= number_format($average_rating, 1, ',', '') ?>/5 (<?= $review_count ?> avis)
            </span>
        </div>
        
        <p class="fs-4 fw-bold"><?= number_format($product['price'], 0, ',', ' ') ?> FCFA</p>
        
        <?php if ($product['stock'] > 0): ?>
            <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="btn btn-success btn-lg">
                <i class="fas fa-cart-plus"></i> Ajouter au panier
            </a>
            <span class="ms-3 badge bg-secondary"><?= $product['stock'] ?> en stock</span>
        <?php else: ?>
            <button class="btn btn-danger btn-lg disabled">Rupture de stock</button>
        <?php endif; ?>
    </div>
</div>

<hr>
<div class="mt-5">
    <h3>Avis des clients (<?= count($reviews) ?>)</h3>
    <?php echo $message; ?>
    
    <div class="list-group">
        <?php if (empty($reviews)): ?>
            <div class="alert alert-info text-center" role="alert">
                Aucun avis pour le moment. Soyez le premier à en laisser un !
            </div>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="list-group-item mb-3">
                    <p class="mb-1 fw-bold"><?= htmlspecialchars($review['name']) ?></p>
                    <small class="text-muted">
                        Le <?= htmlspecialchars(date('d/m/Y', strtotime($review['created_at']))) ?> - Note : <?= htmlspecialchars($review['rating']) ?>/5
                        <span class="text-warning">
                            <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </span>
                    </small>
                    <p class="mb-1"><?= htmlspecialchars($review['comment']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>