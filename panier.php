<?php
session_start();
include 'includes/header.php';
include 'includes/db.php';

$total = 0;
$order_details = "Bonjour, je souhaite commander les produits suivants :\n\n";

// Initialiser le panier s'il n'existe pas ou si le format est incorrect
if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Traitement des requêtes POST (ajout/mise à jour)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Cas où l'utilisateur a cliqué sur 'Ajouter au panier' depuis le catalogue
    if (isset($_POST['action']) && $_POST['action'] == 'ajouter') {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);

        if ($product_id > 0 && $quantity > 0) {
            // Ajouter ou mettre à jour la quantité dans le panier
            if (isset($_SESSION['panier'][$product_id])) {
                $_SESSION['panier'][$product_id] += $quantity;
            } else {
                $_SESSION['panier'][$product_id] = $quantity;
            }
        }
    }
    
    // Cas où l'utilisateur met à jour les quantités directement dans le panier
    if (isset($_POST['update_cart']) && isset($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $productId => $quantity) {
            $productId = intval($productId);
            $quantity = intval($quantity);
            if ($quantity > 0) {
                $_SESSION['panier'][$productId] = $quantity;
            } else {
                unset($_SESSION['panier'][$productId]);
            }
        }
    }
}

// Traitement des requêtes GET (retirer un produit)
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['remove'])) {
    $productId = intval($_GET['remove']);
    if (isset($_SESSION['panier'][$productId])) {
        unset($_SESSION['panier'][$productId]);
    }
    header('Location: panier.php');
    exit();
}

$cart_items_data = [];
$total = 0;

if (!empty($_SESSION['panier'])) {
    $product_ids = array_keys($_SESSION['panier']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($product_ids);
        $cart_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Reconstruire les données du panier avec les informations complètes des produits
        foreach ($cart_products as $product) {
            $quantity = $_SESSION['panier'][$product['id']];
            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;

            $cart_items_data[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                // Correction ici : Utiliser la clé "image" s'il n'y a pas d'image_url
                'image_url' => $product['image_url'] ?? $product['image'] ?? 'https://via.placeholder.com/50'
            ];
            
            // Préparation du message WhatsApp
            $order_details .= "- " . htmlspecialchars($product['name']) . " (" . $quantity . " x " . number_format($product['price'], 0, ',', ' ') . " FCFA) = " . number_format($subtotal, 0, ',', ' ') . " FCFA\n";
        }
        
    } catch (PDOException $e) {
        $message = '<div class="alert alert-danger" role="alert">Erreur de chargement des produits du panier.</div>';
    }
}

$order_details .= "\nTotal de la commande : " . number_format($total, 0, ',', ' ') . " FCFA";
$encoded_message = urlencode($order_details);
$whatsapp_number = "22791599100";
?>

<h1 class="text-center mb-4">Votre panier</h1>

<?php if (empty($cart_items_data)): ?>
    <div class="alert alert-info text-center" role="alert">
        Votre panier est vide. <a href="catalogue.php" class="alert-link">Retourner au catalogue</a>
    </div>
<?php else: ?>
    <form action="panier.php" method="POST">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items_data as $item): ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="img-thumbnail me-2" style="width: 50px; height: 50px; object-fit: cover;">
                            <?= htmlspecialchars($item['name']) ?>
                        </td>
                        <td><?= number_format($item['price'], 0, ',', ' ') ?> FCFA</td>
                        <td>
                            <input type="number" name="quantities[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="1" class="form-control" style="width: 80px;">
                        </td>
                        <td><?= number_format($item['subtotal'], 0, ',', ' ') ?> FCFA</td>
                        <td>
                            <a href="panier.php?remove=<?= $item['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="d-flex justify-content-between">
            <button type="submit" name="update_cart" class="btn btn-secondary">Mettre à jour le panier</button>
            <div class="text-end">
                <h4>Total: <?= number_format($total, 0, ',', ' ') ?> FCFA</h4>
                <a href="https://wa.me/<?= $whatsapp_number ?>?text=<?= $encoded_message ?>" class="btn btn-success btn-lg mt-3">
                    <i class="fab fa-whatsapp"></i> Valider la commande
                </a>
            </div>
        </div>
    </form>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>