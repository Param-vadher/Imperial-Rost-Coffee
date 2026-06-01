<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['id']);
    $product_name = clean_input($_POST['name']);
    $product_price = floatval($_POST['price']);
    $product_image = clean_input($_POST['image']);
    
    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Check if product already in cart
    $found = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            $_SESSION['cart'][$key]['quantity']++;
            $found = true;
            break;
        }
    }
    
    // Add new item to cart
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'image' => $product_image,
            'quantity' => 1
        ];
    }
    
    echo json_encode(['success' => true, 'count' => get_cart_count()]);
    exit();
}
?>
