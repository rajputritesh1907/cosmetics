<?php
session_start();
include 'includes/db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Get form data
    $first_name = $conn->real_escape_string($_POST['first_name'] ?? '');
    $last_name = $conn->real_escape_string($_POST['last_name'] ?? '');
    $pincode = $conn->real_escape_string($_POST['pincode'] ?? '');
    $address1 = $conn->real_escape_string($_POST['address_line1'] ?? '');
    $address2 = $conn->real_escape_string($_POST['address_line2'] ?? '');
    $notes = $conn->real_escape_string($_POST['notes'] ?? '');
    
    // Construct full address
    $shipping_address = "$first_name $last_name, $address1, $address2, Pincode: $pincode. Notes: $notes";
    
    // Fetch Cart Items
    $cart_data = [];
    $total_price = 0;
    
    $sql_c = "SELECT ci.*, p.price FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.user_id = $user_id";
    $res_c = $conn->query($sql_c);
    
    if ($res_c->num_rows > 0) {
        // Insert into orders table
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address) VALUES (?, ?, ?)");
        // Initialize total with 0, update later
        $initial_total = 0;
        $stmt->bind_param("ids", $user_id, $initial_total, $shipping_address);
        
        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;
            
            while($row = $res_c->fetch_assoc()) {
                $pid = $row['product_id'];
                $qty = $row['quantity'];
                $price = $row['price'];
                $line_total = $price * $qty;
                $total_price += $line_total;
                
                // Insert into order_items
                $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES ($order_id, $pid, $qty, $price)");
            }
            
            // Update Order Total
            $conn->query("UPDATE orders SET total_amount = $total_price WHERE id = $order_id");
            
            // Clear Cart
            $conn->query("DELETE FROM cart_items WHERE user_id = $user_id");
            
            // Redirect to success page
            header("Location: order_success.php?id=$order_id");
            exit;
            
        } else {
            echo "Error placing order: " . $conn->error;
        }
        $stmt->close();
    } else {
        echo "Cart is empty.";
    }
} else {
    header("Location: index.php");
}
?>
