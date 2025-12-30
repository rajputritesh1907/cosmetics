<?php
include 'includes/db_connect.php';

$category = isset($_POST['category']) ? $conn->real_escape_string($_POST['category']) : '';
$brand = isset($_POST['brand']) ? $conn->real_escape_string($_POST['brand']) : '';

$sql = "SELECT * FROM products WHERE 1";

if (!empty($category) && $category !== 'All') {
    // Basic mapping or direct match
    if($category == 'Offers') {
        // Example logic for offers
        $sql .= " AND original_price > price";
    } else {
        $sql .= " AND category LIKE '%$category%'";
    }
}

if (!empty($brand)) {
    $sql .= " AND name LIKE '%$brand%'";
}

$sql .= " LIMIT 8";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($product = $result->fetch_assoc()) {
        // Calculate discount for display
        $product['discount'] = null;
        if ($product['original_price'] > $product['price']) {
             $percent = round((($product['original_price'] - $product['price']) / $product['original_price']) * 100);
             $product['discount'] = $percent . '% Off';
        }
?>
    <div class="product-card" style="background: white; border-radius: 8px; overflow: hidden; transition: transform 0.3s ease; position: relative; border: 1px solid #eee;">
        
        <!-- Tag -->
        <div style="position: absolute; top: 10px; left: 10px; background: #fff; padding: 2px 8px; font-size: 10px; font-weight: 700; border-radius: 2px; color: #fc2779; z-index: 2;">BESTSELLER</div>

        <a href="product-details.php?id=<?= $product['id'] ?>" style="text-decoration: none; color: inherit;">
            <div class="product-img" style="height: 250px; background: #fff; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                <img src="<?= $product['image'] ?>" alt="Product" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </a>
        
        <div class="product-info" style="padding: 15px;">
            <h4 style="font-size: 15px; font-weight: 500; margin-bottom: 5px; color: #333; line-height: 1.4; height: 42px; overflow: hidden;"><?= $product['name'] ?></h4>
            <p style="font-size: 12px; color: #888; margin-bottom: 10px;">Volumizing, Long Lasting</p>
            
            <div class="d-flex align-center gap-5" style="margin-bottom: 10px;">
                 <div style="background: green; color: white; padding: 2px 6px; border-radius: 2px; font-size: 10px; font-weight: 700;"><?= $product['rating'] ?> <i class="ri-star-fill"></i></div>
                 <span style="font-size: 12px; color: #888;">(<?= $product['reviews_count'] ?>)</span>
            </div>

            <div class="price-row d-flex align-center gap-10" style="margin-bottom: 15px;">
                <span style="font-weight: 700; font-size: 16px;">₹<?= $product['price'] ?></span>
                <?php if($product['original_price'] > $product['price']): ?>
                <span style="text-decoration: line-through; color: #aaa; font-size: 13px;">₹<?= $product['original_price'] ?></span>
                <span style="color: #fc2779; font-size: 13px; font-weight: 600;"><?= $product['discount'] ?></span>
                <?php endif; ?>
            </div>
        
            <form action="add_to_cart_action.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-weight: 700; background: #fc2779; color: white; border: none; border-radius: 4px; cursor: pointer;">ADD TO BAG</button> 
            </form>
        </div>
    </div>
<?php 
    }
} else {
    echo '<div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #888;">No products found for this selection.</div>';
}
?>
