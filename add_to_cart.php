<?php
session_start();
include 'includes/db.php';

$productId = $_GET['id'] ?? null;
$product = null;

if ($productId) {
    try {
        // Préparer la requête pour récupérer les informations du produit, y compris le stock
        $stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
    } catch (PDOException $e) {
        header('Location: catalogue.php?error=db_error');
        exit();
    }
}

// Vérifier si le produit existe et s'il a du stock
if ($product && $product['stock'] > 0) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Vérifier si le produit est déjà dans le panier
    if (isset($_SESSION['cart'][$productId])) {
        // Vérifier si l'ajout d'une unité ne dépasse pas le stock
        if ($_SESSION['cart'][$productId]['quantity'] < $product['stock']) {
            $_SESSION['cart'][$productId]['quantity']++;
            $_SESSION['message'] = '<div class="alert alert-success">Le produit a été ajouté au panier !</div>';
        } else {
            $_SESSION['message'] = '<div class="alert alert-warning">Vous avez atteint la quantité maximale en stock pour ce produit.</div>';
        }
    } else {
        // Ajouter le produit au panier pour la première fois
        $_SESSION['cart'][$productId] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => 1
        ];
        $_SESSION['message'] = '<div class="alert alert-success">Le produit a été ajouté au panier !</div>';
    }
    
    header('Location: catalogue.php');
    exit();
} else {
    // Rediriger avec un message d'erreur si le produit n'existe pas ou n'a pas de stock
    $_SESSION['message'] = '<div class="alert alert-danger">Le produit n\'a pas pu être ajouté au panier (stock épuisé ou produit introuvable).</div>';
    header('Location: catalogue.php');
    exit();
}