<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['key']) && isset($_POST['quantity'])) {
    $key = intval($_POST['key']);
    $quantity = intval($_POST['quantity']);
    
    if (isset($_SESSION['cart'][$key]) && $quantity > 0) {
        $_SESSION['cart'][$key]['quantity'] = $quantity;
        
        // Calculate new totals
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $tax = $subtotal * 0.08;
        $total = $subtotal + $tax;
        
        echo json_encode([
            'success' => true,
            'item_total' => number_format($_SESSION['cart'][$key]['price'] * $quantity, 2),
            'subtotal' => number_format($subtotal, 2),
            'tax' => number_format($tax, 2),
            'total' => number_format($total, 2),
            'cart_count' => array_sum(array_column($_SESSION['cart'], 'quantity'))
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid item or quantity']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
