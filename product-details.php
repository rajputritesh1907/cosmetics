<?php include 'includes/header.php'; ?>

<div class="container" style="margin-top: 30px; margin-bottom: 60px;">
    
    <?php
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
    // Fallback if ID invalid
    $product = $products[$id] ?? $products[1];
    ?>

    <!-- Breadcrumbs -->
    <div class="breadcrumbs" style="font-size: 13px; color: #888; margin-bottom: 25px;">
        <a href="index.php" style="color: #666;">Home</a> 
        <span style="margin: 0 5px; color: #ccc;">/</span> 
        <a href="products.php" style="color: #666;"><?= $product['category'] ?? 'Makeup' ?></a> 
        <span style="margin: 0 5px; color: #ccc;">/</span> 
        <span style="color: #333; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 200px; display: inline-block; vertical-align: bottom;"><?= $product['name'] ?></span>
    </div>

    <div class="product-details-container d-flex" style="gap: 50px; align-items: flex-start; position: relative;">
        
        <!-- Left: Image Gallery -->
        <div class="product-gallery" style="flex: 0 0 45%; position: sticky; top: 100px;">
            <div class="main-image-container" style="border: 1px solid #e1e1e1; border-radius: 4px; padding: 20px; margin-bottom: 15px; position: relative; overflow: hidden; background: white;">
                <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" style="width: 100%; height: auto; display: block; transition: transform 0.5s ease;" id="mainProductImage">
                <div style="position: absolute; top: 10px; left: 10px; z-index: 10;">
                    <span style="background: #fff; color: #fc2779; font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 2px; text-transform: uppercase; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">Bestseller</span>
                </div>
            </div>
            
            <div class="thumbnail-list d-flex gap-10" style="overflow-x: auto; padding-bottom: 5px;">
                <?php for($k=1; $k<=5; $k++): ?>
                <div class="thumb" onclick="swapImage(this)" style="width: 70px; height: 70px; border: 1px solid #ddd; border-radius: 4px; padding: 5px; cursor: pointer; opacity: 0.7; transition: 0.3s; flex-shrink: 0;">
                    <img src="<?= $product['image'] ?>" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Right: Details -->
        <div class="product-info-side" style="flex: 1;">
            
            <!-- Title & Rating -->
            <h1 style="font-size: 28px; font-weight: 600; margin-bottom: 10px; color: #001325; line-height: 1.3;"><?= $product['name'] ?></h1>
            
            <div class="d-flex align-center gap-10" style="margin-bottom: 20px;">
                 <div style="background: #001325; color: white; padding: 4px 8px; border-radius: 2px; font-size: 14px; font-weight: 700; display: flex; align-items: center; gap: 4px;">
                     <?= $product['rating'] ?> <i class="ri-star-fill" style="color: white; font-size: 12px;"></i>
                 </div>
                 <div style="height: 20px; width: 1px; background: #ccc;"></div>
                 <span style="font-size: 14px; color: #666; font-weight: 500; cursor: pointer;"><?= number_format($product['reviews_count']) ?> Ratings & Reviews</span>
            </div>

            <!-- Price -->
            <div class="price-section" style="margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #eef0f5;">
                <div class="d-flex align-center gap-10" style="margin-bottom: 5px;">
                    <span style="font-size: 28px; font-weight: 600; color: #001325;">₹<?= number_format($product['price']) ?></span>
                    <?php if($product['original_price'] > $product['price']): ?>
                    <span style="text-decoration: line-through; color: #9aa8b5; font-size: 18px;">₹<?= number_format($product['original_price']) ?></span>
                    <span style="color: #008945; font-weight: 600; font-size: 18px;"><?= $product['discount'] ?? '20% Off' ?></span>
                    <?php endif; ?>
                </div>
                <p style="font-size: 13px; color: #9aa8b5;">(Inclusive of all taxes)</p>
            </div>

            <!-- Shade Selector Simulation -->
            <div class="shades-section" style="margin-bottom: 30px;">
                <div class="d-flex justify-between" style="margin-bottom: 10px;">
                    <h4 style="font-size: 16px; font-weight: 600; color: #001325;">Shade <span style="font-weight: 400; color: #666;">(Bon Bon)</span></h4>
                </div>
                
                <div class="d-flex gap-10" style="flex-wrap: wrap;">
                    <?php 
                    $shades = ['#D32F2F', '#C2185B', '#7B1FA2', '#512DA8', '#303F9F', '#C62828', '#880e4f', '#b71c1c'];
                    foreach($shades as $i => $shade): 
                        $active = $i === 0 ? 'border-color: #000; transform: scale(1.1);' : 'border-color: transparent;';
                    ?>
                    <div class="shade-outer" style="border: 2px solid; padding: 2px; border-radius: 50%; cursor: pointer; transition: 0.3s; <?= $active ?>">
                        <div class="shade-circle" style="width: 32px; height: 32px; border-radius: 50%; background: <?= $shade ?>;"></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons d-flex gap-15" style="margin-bottom: 30px;">
                <form action="add_to_cart_action.php" method="POST" style="flex: 2;">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 16px; font-weight: 700; text-transform: uppercase; background: #fc2779; border-radius: 4px; box-shadow: 0 4px 10px rgba(252, 39, 121, 0.2);">ADD TO BAG</button>
                </form>
                <button onclick="toggleWishlist(<?= $product['id'] ?>)" class="btn" style="flex: 1; padding: 16px; font-size: 16px; font-weight: 600; border: 1px solid #e1e1e1; background: white; color: #001325; border-radius: 4px; display: flex; align-items: center; justify-content: center; gap: 5px; cursor: pointer;">
                    <i class="ri-heart-line" style="font-size: 20px;"></i> Wishlist
                </button>
            </div>

            <!-- Check Delivery -->
            <div class="pincode-check" style="margin-bottom: 30px; background: #f3f3f3; padding: 15px 20px; border-radius: 4px;">
                 <div class="d-flex align-center gap-10" style="margin-bottom: 8px;">
                     <i class="ri-map-pin-line" style="font-size: 18px; color: #333;"></i>
                     <h5 style="font-size: 14px; font-weight: 600; color: #333;">Check Delivery Options</h5>
                 </div>
                 <div class="d-flex" style="background: white; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; height: 40px;">
                     <input type="text" placeholder="Enter Pincode" style="flex: 1; border: none; padding: 0 15px; font-size: 14px; outline: none;">
                     <button style="border: none; background: white; padding: 0 15px; font-weight: 700; color: #fc2779; cursor: pointer;">CHECK</button>
                 </div>
            </div>

            <!-- Details Tabs -->
            <div class="details-accordion">
                <style>
                    details { border-bottom: 1px solid #eef0f5; }
                    details summary { padding: 18px 0; font-weight: 600; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; font-size: 15px; color: #001325; }
                    details[open] summary { color: #fc2779; }
                    details p { color: #505c6e; line-height: 1.6; font-size: 14px; padding-bottom: 20px; }
                </style>
                <details open>
                    <summary>Description <i class="ri-add-line"></i></summary>
                    <p>Discover the best version of yourself with our premium selection. Enriched with natural ingredients, this product ensures long-lasting wear and vibrant payoff. Perfect for daily use and special occasions alike.</p>
                </details>
                <details>
                    <summary>Ingredients <i class="ri-add-line"></i></summary>
                    <p>Aqua, Glycerin, Niacinamide, Vitamin E extracts, Shea Butter, Natural Fragrance.</p>
                </details>
                <details>
                    <summary>How to Use <i class="ri-add-line"></i></summary>
                    <p>Apply generously on clean skin. Massage gently until absorbed. For external use only.</p>
                </details>
            </div>
            
            <!-- Trust Badges -->
            <div class="d-flex align-center gap-20" style="margin-top: 30px; border-top: 1px solid #eef0f5; padding-top: 20px;">
                <div class="d-flex align-center gap-5">
                    <img src="https://images-static.nykaa.com/uploads/c5e533c2-06e1-432d-8d48-93661138240a.png" width="35" alt="Authentic">
                    <span style="font-size: 12px; font-weight: 600; color: #666;">100% Authentic</span>
                </div>
                 <div class="d-flex align-center gap-5">
                    <img src="https://images-static.nykaa.com/uploads/223708e9-d4ce-4560-af49-563b7154fb91.png" width="35" alt="Return">
                    <span style="font-size: 12px; font-weight: 600; color: #666;">Easy Return Policy</span>
                </div>
            </div>

        </div>
    </div>
    
    <!-- Similar Products -->
    <div class="similar-products" style="margin-top: 60px;">
        <h3 class="section-title" style="text-align: left; margin-left: 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">You May Also Like</h3>
        
        <div class="d-flex" style="gap: 20px; overflow-x: auto; padding-bottom: 20px; padding-top: 10px;">
            <?php 
            $count = 0;
            foreach($products as $p): 
                if($p['id'] == $id) continue;
                if($count >= 6) break;
                $count++;
            ?>
            <a href="product-details.php?id=<?= $p['id'] ?>" style="min-width: 200px; text-decoration: none; color: inherit; border: 1px solid #eee; border-radius: 8px; padding: 10px; background: white;">
                <div style="height: 180px; width: 100%; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                    <img src="<?= $p['image'] ?>" style="max-height: 100%;">
                </div>
                <div style="font-size: 13px; font-weight: 600; color: #333; height: 36px; overflow: hidden; margin-bottom: 5px;"><?= $p['name'] ?></div>
                <div style="font-weight: 700; font-size: 14px;">₹<?= $p['price'] ?></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Simple JS for Image Swap -->
<script>
    function swapImage(el) {
        document.getElementById('mainProductImage').src = el.querySelector('img').src;
        document.querySelectorAll('.thumb').forEach(t => t.style.opacity = '0.7');
        el.style.opacity = '1';
    }

    function toggleWishlist(pid) {
        fetch('wishlist_action.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_id=' + pid
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'error') {
                alert(data.message);
                window.location.href = 'login.php';
            } else {
                if(data.action === 'added') {
                    alert('Added to Wishlist!');
                } else {
                    alert('Removed from Wishlist!');
                }
            }
        })
        .catch(err => console.error(err));
    }
</script>

<?php include 'includes/footer.php'; ?>