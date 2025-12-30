<?php include 'includes/header.php'; ?>

<?php
// key metrics
$products_count = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'] ?? 0;
$users_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'] ?? 0;

// Need to check if orders table exists before querying
$orders_count = 0;
$revenue = 0;
$check_orders = $conn->query("SHOW TABLES LIKE 'orders'");
if ($check_orders->num_rows > 0) {
    $orders_count = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'] ?? 0;
    $revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders")->fetch_assoc()['total'] ?? 0;
}
?>

<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
    <div class="card" style="border-left: 4px solid #007bff;">
        <h3 style="font-size: 14px; color: #6c757d; text-transform: uppercase;">Total Orders</h3>
        <p style="font-size: 24px; font-weight: bold; margin-top: 10px;"><?= $orders_count ?></p>
    </div>
    <div class="card" style="border-left: 4px solid #28a745;">
        <h3 style="font-size: 14px; color: #6c757d; text-transform: uppercase;">Total Revenue</h3>
        <p style="font-size: 24px; font-weight: bold; margin-top: 10px;">₹<?= number_format($revenue, 2) ?></p>
    </div>
    <div class="card" style="border-left: 4px solid #17a2b8;">
        <h3 style="font-size: 14px; color: #6c757d; text-transform: uppercase;">Total Products</h3>
        <p style="font-size: 24px; font-weight: bold; margin-top: 10px;"><?= $products_count ?></p>
    </div>
    <div class="card" style="border-left: 4px solid #ffc107;">
        <h3 style="font-size: 14px; color: #6c757d; text-transform: uppercase;">Total Users</h3>
        <p style="font-size: 24px; font-weight: bold; margin-top: 10px;"><?= $users_count ?></p>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom: 20px;">Recent Orders</h3>
    <?php if ($orders_count > 0): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Modify this to JOIN users table if you added 'users' table logic
            // Assuming users table has 'name' or just fetching user_id from orders for now
            $sql_recent = "SELECT o.*, u.name as customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5";
            $res_recent = $conn->query($sql_recent);
            
            if ($res_recent && $res_recent->num_rows > 0) {
                while($row = $res_recent->fetch_assoc()) {
                    $status_class = 'status-pending';
                    if($row['status'] == 'Completed') $status_class = 'status-completed';
                    if($row['status'] == 'Cancelled') $status_class = 'status-cancelled';
                    ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['customer_name'] ?? 'Unknown') ?></td>
                        <td>₹<?= $row['total_amount'] ?></td>
                        <td><span class="status-badge <?= $status_class ?>"><?= $row['status'] ?></span></td>
                        <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='5'>No orders found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No orders table or data found.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
