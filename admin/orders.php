<?php include 'includes/header.php'; 

// Check for status update
if(isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");
}
?>

<div class="card">
    <h3>Orders Management</h3>
    
    <table class="table" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Address</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Left join with users to get name if possible
            $sql = "SELECT o.*, u.name as customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
            $res = $conn->query($sql);
            
            if($res && $res->num_rows > 0):
                while($row = $res->fetch_assoc()):
            ?>
            <tr>
                <td>#<?= $row['id'] ?></td>
                <td>
                    <div style="font-weight: bold;"><?= htmlspecialchars($row['customer_name'] ?? 'Guest') ?></div>
                    <div style="font-size: 11px; color: #888;">ID: <?= $row['user_id'] ?></div>
                </td>
                <td style="max-width: 250px; font-size: 13px;">
                    <?= htmlspecialchars($row['shipping_address']) ?>
                </td>
                <td>₹<?= $row['total_amount'] ?></td>
                <td>
                    <form method="POST" style="display: flex; gap: 5px;">
                        <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                        <select name="status" onchange="this.form.submit()" style="padding: 5px; border-radius: 4px; border: 1px solid #ddd; font-size: 12px;">
                            <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="Processing" <?= $row['status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
                            <option value="Shipped" <?= $row['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                            <option value="Completed" <?= $row['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="Cancelled" <?= $row['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                        <input type="hidden" name="update_status" value="1">
                    </form>
                </td>
                <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                <td>
                    <a href="order_details.php?id=<?= $row['id'] ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">View</a>
                </td>
            </tr>
            <?php endwhile; 
            else: ?>
            <tr><td colspan="7">No orders found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
