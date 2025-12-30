<?php include 'includes/header.php'; 

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$order = null;
$items = [];

if($id > 0) {
    // Get Order Info
    $order_res = $conn->query("SELECT o.*, u.name as customer_name, u.email FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = $id");
    if($order_res->num_rows > 0) {
        $order = $order_res->fetch_assoc();
        
        // Get Order Items
        $items_res = $conn->query("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $id");
        while($row = $items_res->fetch_assoc()) {
            $items[] = $row;
        }
    }
}

if(!$order) {
    echo "Order not found.";
    exit;
}
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
        <div>
            <h3>Order #<?= $order['id'] ?> Details</h3>
            <p style="color: #666; font-size: 14px;">Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
        </div>
        <div>
             <span class="status-badge" style="background: #eee; font-size: 14px;"><?= $order['status'] ?></span>
        </div>
    </div>
    
    <div style="display: flex; gap: 40px; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
        <div style="flex: 1;">
            <h4 style="font-size: 14px; text-transform: uppercase; color: #888; margin-bottom: 10px;">Billing & Shipping</h4>
            <p style="font-weight: bold;"><?= htmlspecialchars($order['customer_name']) ?></p>
            <p><?= htmlspecialchars($order['email']) ?></p>
            <p style="margin-top: 5px; color: #555;"><?= htmlspecialchars($order['shipping_address']) ?></p>
        </div>
        <div style="flex: 1;">
             <h4 style="font-size: 14px; text-transform: uppercase; color: #888; margin-bottom: 10px;">Payment Info</h4>
             <p>Method: <strong>Cash on Delivery</strong></p>
             <p>Total: <strong style="color: #28a745; font-size: 18px;">₹<?= $order['total_amount'] ?></strong></p>
        </div>
    </div>

    <h4>Order Items</h4>
    <table class="table" style="margin-top: 10px;">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td style="display: flex; align-items: center; gap: 15px;">
                    <img src="../<?= $item['image'] ?>" width="50" height="50" style="object-fit: contain; border: 1px solid #ddd; border-radius: 4px;">
                    <?= $item['name'] ?>
                </td>
                <td>₹<?= $item['price_at_purchase'] ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>₹<?= $item['price_at_purchase'] * $item['quantity'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div style="margin-top: 20px; text-align: right;">
        <a href="orders.php" class="btn" style="background: #6c757d; color: white;">Back to Orders</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
