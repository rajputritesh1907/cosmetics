<?php
session_start();
include 'includes/db_connect.php';

if (isset($_POST['product_id'])) {
    $id = intval($_POST['product_id']);
    
    // If user is logged in, save to DB
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        
        // Check if item exists in cart
        $check_sql = "SELECT * FROM cart_items WHERE user_id = $user_id AND product_id = $id";
        $check_res = $conn->query($check_sql);
        
        if ($check_res->num_rows > 0) {
            // Update quantity
            $conn->query("UPDATE cart_items SET quantity = quantity + 1 WHERE user_id = $user_id AND product_id = $id");
        } else {
            // Insert
            $conn->query("INSERT INTO cart_items (user_id, product_id, quantity) VALUES ($user_id, $id, 1)");
        }
    } else {
        // Fallback to Session for guest
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
    }
}

// Redirect back to where they came from
$redirect = $_SERVER['HTTP_REFERER'] ?? '../index.php';
session_write_close();
header("Location: $redirect");
exit;
?>