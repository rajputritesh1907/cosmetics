<?php
session_start();
include 'includes/db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    // If getting via AJAX, return JSON
    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        echo json_encode(['status' => 'error', 'message' => 'Please login first']);
        exit;
    }
    // Else redirect
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $user_id = $_SESSION['user_id'];
    
    // Check if in wishlist
    $check_sql = "SELECT * FROM wishlist WHERE user_id = $user_id AND product_id = $product_id";
    $result = $conn->query($check_sql);
    
    if ($result->num_rows > 0) {
        // Remove
        $conn->query("DELETE FROM wishlist WHERE user_id = $user_id AND product_id = $product_id");
        $action = 'removed';
    } else {
        // Add
        $conn->query("INSERT INTO wishlist (user_id, product_id) VALUES ($user_id, $product_id)");
        $action = 'added';
    }
    
    echo json_encode(['status' => 'success', 'action' => $action]);
}
?>
