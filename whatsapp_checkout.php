<?php
session_start();
include 'includes/db.php';

// Vérifier si le panier est vide ou si l'utilisateur n'est pas connecté
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: panier.php');
    exit();
}

if (!isset($_SESSION['user'])) {
    $_SESSION['message'] = '<div class="alert alert-warning">Veuillez vous connecter pour valider votre commande.</div>';
    header('Location: connexion.php');
    exit();
}

$cart = $_SESSION['cart'];
$user = $_SESSION['user'];

// 1. Construire le message de la commande
$message = "Bonjour, je souhaite passer une commande.\n\n";
$message .= "Client : " . $user['name'] . "\n";
$message .= "ID Client : " . $user['id'] . "\n\n";
$message .= "Détails de la commande :\n";

$total = 0;
foreach ($cart as $productId => $item) {
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
    $message .= "- " . $item['name'] . " x" . $item['quantity'] . " (" . number_format($subtotal, 2) . " €)\n";
}

$message .= "\nTotal : " . number_format($total, 2) . " €\n\n";
$message .= "Merci de confirmer la commande.";

// 2. Préparer le numéro de téléphone et l'encoder pour l'URL
// Remplacez '227xxxxxxxxx' par le numéro de téléphone du producteur ou de l'administrateur,
// y compris l'indicatif du pays (227 pour le Niger).
$whatsapp_number = "2279xxxxxxxxx"; 

$whatsapp_url = "https://wa.me/" . $whatsapp_number . "?text=" . urlencode($message);

// 3. Vider le panier après la génération de la commande
unset($_SESSION['cart']);

// 4. Rediriger l'utilisateur vers WhatsApp
header('Location: ' . $whatsapp_url);
exit();
?>