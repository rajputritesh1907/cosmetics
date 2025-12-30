<?php 
include 'includes/header.php'; 

// Check for Search Query
if (isset($_GET['q'])) {
    $search_query = $conn->real_escape_string($_GET['q']);
    $sql = "SELECT * FROM products WHERE name LIKE '%$search_query%' OR description LIKE '%$search_query%' OR category LIKE '%$search_query%'";
    $result = $conn->query($sql);
    
    $products = []; // Reset products array
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[$row['id']] = $row;
            // Calculate discount
             if (isset($row['original_price']) && $row['original_price'] > $row['price']) {
                 $percent = round((($row['original_price'] - $row['price']) / $row['original_price']) * 100);
                 $products[$row['id']]['discount'] = $percent . '% Off';
            } else {
                 $products[$row['id']]['discount'] = null;
            }
        }
    }
}
?>

<div class="container" style="margin-top: 20px; margin-bottom: 40px;">
    <!-- Breadcrumbs -->
    <div class="breadcrumbs" style="font-size: 12px; color: #888; margin-bottom: 20px;">
        <a href="index.php">Home</a> <span style="margin: 0 5px;">/</span> <span>Makeup</span> <span style="margin: 0 5px;">/</span> <span style="font-weight: 600; color: black;">Lipstick</span>
    </div>

    <div class="page-layout d-flex" style="gap: 20px; align-items: flex-start;">
        
        <!-- Sidebar Filters -->
        <aside class="sidebar" style="width: 250px; flex-shrink: 0; background: white; border: 1px solid #e1e1e1; border-radius: 4px;">
            <div class="filter-header" style="padding: 15px; border-bottom: 1px solid #eee;">
                <h4 style="font-size: 16px; font-weight: 700;">Filters</h4>
            </div>
            
            <!-- Price Filter -->
            <div class="filter-group" style="padding: 15px; border-bottom: 1px solid #eee;">
                <h5 style="font-size: 14px; margin-bottom: 10px; font-weight: 600;">Price</h5>
                <ul style="font-size: 13px; color: #555;">
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> Rs. 0 - Rs. 499</label></li>
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> Rs. 500 - Rs. 999</label></li>
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> Rs. 1000 - Rs. 1999</label></li>
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> Rs. 2000+</label></li>
                </ul>
            </div>

            <!-- Brand Filter -->
            <div class="filter-group" style="padding: 15px; border-bottom: 1px solid #eee;">
                <h5 style="font-size: 14px; margin-bottom: 10px; font-weight: 600;">Brands</h5>
                <div style="margin-bottom: 10px;">
                    <input type="text" placeholder="Search" style="width: 100%; padding: 5px; border: 1px solid #eee; border-radius: 4px; font-size: 12px;">
                </div>
                <ul style="font-size: 13px; color: #555; max-height: 150px; overflow-y: auto;">
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> Nykaa Cosmetics</label></li>
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> Lakme</label></li>
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> Maybelline</label></li>
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> MAC</label></li>
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> Huda Beauty</label></li>
                </ul>
            </div>

             <!-- Rating Filter -->
            <div class="filter-group" style="padding: 15px;">
                <h5 style="font-size: 14px; margin-bottom: 10px; font-weight: 600;">Avg Customer Rating</h5>
                <ul style="font-size: 13px; color: #555;">
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> 4 stars & above</label></li>
                    <li style="margin-bottom: 8px;"><label class="d-flex align-center gap-5"><input type="checkbox"> 3 stars & above</label></li>
                </ul>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="product-listing" style="flex-grow: 1;">
            
            <!-- Banner -->
            <div class="listing-banner" style="margin-bottom: 20px;">
                <img src="https://placehold.co/900x150/fc2779/white?text=Lipstick+Festival+-+Flat+20%25+Off" alt="Banner" style="width: 100%; border-radius: 8px;">
            </div>

            <!-- Toolbar -->
            <div class="toolbar d-flex justify-between align-center" style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <h1 style="font-size: 20px; font-weight: 700;">
                    <?= isset($_GET['q']) ? 'Search Results for "' . htmlspecialchars($_GET['q']) . '"' : 'All Products' ?> 
                    <span style="font-size: 14px; color: #888; font-weight: 400;">(<?= count($products) ?> items)</span>
                </h1>
                
                <div class="sort-by d-flex align-center gap-10">
                    <span style="font-size: 14px; font-weight: 600;">Sort By:</span>
                    <select style="border: 1px solid #ddd; padding: 5px 10px; border-radius: 4px; font-size: 14px;">
                        <option>Popularity</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Newest First</option>
                    </select>
                </div>
            </div>

            <!-- Grid -->
            <div class="product-grid-view" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                 <?php foreach($products as $product): ?>
                 <!-- Card -->
                 <div class="product-card" style="background: white; border-radius: 8px; overflow: hidden; transition: box-shadow 0.3s ease; position: relative; border: 1px solid #eee;">
                        
                        <!-- Wishlist Heart -->
                        <button style="position: absolute; top: 10px; right: 10px; background: white; border: none; width: 30px; height: 30px; border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.1); cursor: pointer; z-index: 2; display: flex; align-items: center; justify-content: center;">
                            <i class="ri-heart-line" style="color: #ccc;"></i>
                        </button>

                        <a href="product-details.php?id=<?= $product['id'] ?>" style="text-decoration: none; color: inherit;">
                            <div class="product-img" style="height: 220px; background: #fff; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 20px;">
                                <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" style="max-height: 100%;">
                            </div>
                            
                            <div class="product-info" style="padding: 15px;">
                                <h4 style="font-size: 14px; font-weight: 500; margin-bottom: 5px; color: #333; line-height: 1.4; height: 40px; overflow: hidden;"><?= $product['name'] ?></h4>
                                <p style="font-size: 12px; color: #888; margin-bottom: 10px;">Volumizing, Long Lasting</p>
                                
                                <div class="d-flex align-center gap-5" style="margin-bottom: 10px;">
                                    <div style="background: white; border: 1px solid #eee; color: #333; padding: 2px 6px; border-radius: 2px; font-size: 10px; font-weight: 700;"><?= $product['rating'] ?> <i class="ri-star-fill" style="color: gold;"></i></div>
                                    <span style="font-size: 12px; color: #888;">(<?= $product['reviews_count'] ?>)</span>
                                </div>

                                <div class="price-row d-flex align-center gap-10" style="margin-bottom: 10px;">
                                    <span style="font-weight: 700; font-size: 16px;">₹<?= $product['price'] ?></span>
                                    <?php if($product['original_price'] > $product['price']): ?>
                                    <span style="text-decoration: line-through; color: #aaa; font-size: 13px;">₹<?= $product['original_price'] ?></span>
                                    <span style="color: var(--primary-pink); font-size: 13px; font-weight: 600;"><?= $product['discount'] ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                        
                         <!-- Add to Cart Form -->
                        <form action="add_to_cart_action.php" method="POST">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" class="preview-btn" style="width: 100%; border: none; background: white; cursor: pointer; text-align: center; padding: 10px; border-top: 1px solid #eee; color: var(--primary-pink); font-weight: 600; font-size: 14px;">
                                Add to Bag
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <div class="pagination d-flex justify-center" style="margin-top: 40px; gap: 10px;">
                <button class="btn" style="border: 1px solid #eee; background: white;">Previous</button>
                <button class="btn btn-primary">1</button>
                <button class="btn" style="border: 1px solid #eee; background: white;">2</button>
                <button class="btn" style="border: 1px solid #eee; background: white;">3</button>
                <button class="btn" style="border: 1px solid #eee; background: white;">Next</button>
            </div>

        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>