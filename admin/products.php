<?php include 'includes/header.php'; ?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Product Management</h3>
        <div style="display: flex; gap: 10px;">
            <a href="product_export.php" class="btn" style="background: #28a745; color: white;"><i class="ri-download-line"></i> Export CSV</a>
            <a href="product_import.php" class="btn" style="background: #17a2b8; color: white;"><i class="ri-upload-line"></i> Import CSV</a>
            <a href="product_form.php" class="btn btn-primary"><i class="ri-add-line"></i> Add New Product</a>
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM products ORDER BY id DESC");
            while($row = $res->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><img src="../<?= $row['image'] ?>" width="40" height="40" style="object-fit:cover; border-radius:4px;"></td>
                <td style="max-width:300px;"><?= $row['name'] ?></td>
                <td>₹<?= $row['price'] ?></td>
                <td><?= $row['category'] ?></td>
                <td>
                    <a href="product_form.php?id=<?= $row['id'] ?>" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                    <a href="product_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
