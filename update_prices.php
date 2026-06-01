<?php
// Update Product Prices Script
require_once 'includes/db_connect.php';

// Updated prices based on Indian market rates (in Rupees)
$prices = [
    'Caffe Latte' => 350.00,
    'Cappuccino' => 320.00,
    'Caramel Macchiato' => 420.00,
    'Iced Americano' => 280.00,
    'Cold Brew Coffee' => 350.00,
    'Green Tea Latte' => 380.00,
    'Chai Tea Latte' => 320.00,
    'Chocolate Croissant' => 180.00,
    'Blueberry Muffin' => 150.00,
    'Caramel Frappuccino' => 450.00
];

echo "<h2>Updating Product Prices...</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Product Name</th><th>Old Price</th><th>New Price</th><th>Status</th></tr>";

foreach ($prices as $product_name => $new_price) {
    // Get current price
    $query = "SELECT price FROM products WHERE name = '$product_name'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $old_price = $row['price'];
        
        // Update price
        $update = "UPDATE products SET price = $new_price WHERE name = '$product_name'";
        if (mysqli_query($conn, $update)) {
            echo "<tr>";
            echo "<td>$product_name</td>";
            echo "<td>₹" . number_format($old_price, 2) . "</td>";
            echo "<td>₹" . number_format($new_price, 2) . "</td>";
            echo "<td style='color: green;'>✅ Updated</td>";
            echo "</tr>";
        } else {
            echo "<tr>";
            echo "<td>$product_name</td>";
            echo "<td>₹" . number_format($old_price, 2) . "</td>";
            echo "<td>₹" . number_format($new_price, 2) . "</td>";
            echo "<td style='color: red;'>❌ Failed</td>";
            echo "</tr>";
        }
    }
}

echo "</table>";
echo "<br><br>";
echo "<a href='menu.php' style='display: inline-block; padding: 10px 20px; background: #00704A; color: white; text-decoration: none; border-radius: 8px;'>View Menu</a>";
echo " ";
echo "<a href='index.php' style='display: inline-block; padding: 10px 20px; background: #1e3932; color: white; text-decoration: none; border-radius: 8px;'>Go to Home</a>";

mysqli_close($conn);
?>
