<?php include 'includes/header.php'; ?>

<div class="container" style="margin-top: 30px; margin-bottom: 60px;">
    
    <?php
    if (!isset($_SESSION['user_id'])) {
        echo "<script>window.location.href='login.php';</script>";
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    $wishlist_items = [];
    $sql_w = "SELECT * FROM wishlist WHERE user_id = $user_id";
    $res_w = $conn->query($sql_w);
    
    if ($res_w->num_rows > 0) {
        while($row = $res_w->fetch_assoc()) {
            $wishlist_items[] = $row['product_id'];
        }
    }

    $count = count($wishlist_items);
    ?>

    <h1 style="font-size: 24px; font-weight: 700; margin-bottom: 30px; text-transform: uppercase;">My Wishlist <span style="font-size: 16px; color: #888; font-weight: 400;">(<?= $count ?>)</span></h1>
    
    <?php if ($count > 0): ?>
    <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 25px;">
        <?php 
        foreach($wishlist_items as $pid): 
            $product = $products[$pid];
        ?>
        <div class="product-card" style="background: white; border-radius: 8px; overflow: hidden; transition: transform 0.3s ease; position: relative; border: 1px solid #eee;">
            
            <a href="product-details.php?id=<?= $product['id'] ?>" style="text-decoration: none; color: inherit;">
                <div class="product-img" style="height: 250px; background: #fff; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <img src="<?= $product['image'] ?>" alt="Product" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </a>
            
            <div class="product-info" style="padding: 15px;">
                <h4 style="font-size: 15px; font-weight: 500; margin-bottom: 5px; color: #333; line-height: 1.4; height: 42px; overflow: hidden;"><?= $product['name'] ?></h4>
                <div class="price-row d-flex align-center gap-10" style="margin-bottom: 15px;">
                    <span style="font-weight: 700; font-size: 16px;">₹<?= $product['price'] ?></span>
                    <?php if($product['original_price'] > $product['price']): ?>
                    <span style="text-decoration: line-through; color: #aaa; font-size: 13px;">₹<?= $product['original_price'] ?></span>
                    <?php endif; ?>
                </div>
            
                <div class="d-flex gap-10">
                    <!-- Move to Cart -->
                    <form action="add_to_cart_action.php" method="POST" style="flex: 1;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px; font-size: 14px;">MOVE TO BAG</button>
                    </form>
                    
                    <!-- Remove -->
                     <button onclick="removeFromWishlist(<?= $product['id'] ?>)" class="btn" style="border: 1px solid #ddd; padding: 10px;">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state text-center" style="padding: 60px;  ">
        <i class="ri-heart-line" style="font-size: 60px; color: #eee;"></i>
        <h3 style="margin-top: 20px;">Your wishlist is empty</h3>
        <p style="color: #888; margin-bottom: 20px;">Save items you love to view them here.</p>
        <a href="index.php" class="btn btn-primary">Start Shopping</a>
    </div>
    <?php endif; ?>
</div>

<script>
function removeFromWishlist(pid) {
    fetch('wishlist_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'product_id=' + pid
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            location.reload();
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>
