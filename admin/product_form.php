<?php include 'includes/header.php'; 

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = [
    'name' => '', 'description' => '', 'price' => '', 'original_price' => '', 
    'image' => '', 'category' => 'Makeup'
];

if($id > 0) {
    $res = $conn->query("SELECT * FROM products WHERE id = $id");
    if($res->num_rows > 0) $product = $res->fetch_assoc();
}

// Handle Form Submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = $_POST['price'];
    $original_price = $_POST['original_price'];
    $category = $conn->real_escape_string($_POST['category']);
    // Image handling simple text for now
    $image = $conn->real_escape_string($_POST['image']);

    if($id > 0) {
        // Update
        $sql = "UPDATE products SET name='$name', description='$description', price='$price', original_price='$original_price', category='$category', image='$image' WHERE id=$id";
    } else {
        // Insert
        $sql = "INSERT INTO products (name, description, price, original_price, category, image) VALUES ('$name', '$description', '$price', '$original_price', '$category', '$image')";
    }
    
    if($conn->query($sql)) {
         echo "<script>window.location.href='products.php';</script>";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3 style="margin-bottom: 20px;"><?= $id > 0 ? 'Edit' : 'Add' ?> Product</h3>
    
    <?php if(isset($error)): ?>
        <div style="color:red; margin-bottom: 15px;"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Product Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Description</label>
            <textarea name="description" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; height: 100px;"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
        
        <div style="display: flex; gap: 20px; margin-bottom: 15px;">
            <div style="flex: 1;">
                 <label style="display: block; margin-bottom: 5px; font-weight: 600;">Price</label>
                 <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
             <div style="flex: 1;">
                 <label style="display: block; margin-bottom: 5px; font-weight: 600;">MRP (Original Price)</label>
                 <input type="number" step="0.01" name="original_price" value="<?= $product['original_price'] ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Category</label>
            <select name="category" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="Makeup" <?= $product['category'] == 'Makeup' ? 'selected' : '' ?>>Makeup</option>
                <option value="Skin" <?= $product['category'] == 'Skin' ? 'selected' : '' ?>>Skin</option>
                <option value="Hair" <?= $product['category'] == 'Hair' ? 'selected' : '' ?>>Hair</option>
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Image Path / URL</label>
            <input type="text" name="image" value="<?= $product['image'] ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            <small style="color: #888;">Example: assets/images/products/my-product.png</small>
        </div>

        <button type="submit" class="btn btn-primary">Save Product</button>
        <a href="products.php" class="btn" style="background: #ccc; margin-left: 10px;">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
