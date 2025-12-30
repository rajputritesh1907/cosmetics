<?php
session_start();
include 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['product_id'] ?? 0);

    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        
        // Database Logic
        if ($action === 'remove') {
            $conn->query("DELETE FROM cart_items WHERE user_id = $user_id AND product_id = $id");
        } elseif ($action === 'increase') {
             $conn->query("UPDATE cart_items SET quantity = quantity + 1 WHERE user_id = $user_id AND product_id = $id");
        } elseif ($action === 'decrease') {
            // Check current qty
            $res = $conn->query("SELECT quantity FROM cart_items WHERE user_id = $user_id AND product_id = $id");
            if ($row = $res->fetch_assoc()) {
                if ($row['quantity'] > 1) {
                    $conn->query("UPDATE cart_items SET quantity = quantity - 1 WHERE user_id = $user_id AND product_id = $id");
                } else {
                    $conn->query("DELETE FROM cart_items WHERE user_id = $user_id AND product_id = $id");
                }
            }
        }
    } else {
        // Session Logic
        if ($action === 'remove') {
            if (isset($_SESSION['cart'][$id])) {
                unset($_SESSION['cart'][$id]);
            }
        } elseif ($action === 'increase') {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]++;
            }
        } elseif ($action === 'decrease') {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]--;
                // Remove if 0
                if ($_SESSION['cart'][$id] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
            }
        }
    }
}

// Redirect back to cart
header("Location: cart.php");
session_write_close();
exit;
