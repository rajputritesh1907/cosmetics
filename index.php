<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Header already starts session and includes data.php
include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="hero-section" style="margin-top: 20px; margin-bottom: 40px;">
    <div class="container">
        <div class="slider-container" style="position: relative; height: 400px; overflow: hidden; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <!-- Slide 1 -->
            <div class="slide active" style="background: url('assets/images/banner/banner1.png') no-repeat center center/cover; height: 100%;"></div>
            
            <!-- Slide 2 -->
             <div class="slide" style="display: none; background: url('assets/images/banner/banner.png') no-repeat center center/cover; height: 100%;"></div>
            
            <!-- Slider Controls -->
            <button class="prev-btn" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.8); border: none; padding: 15px; border-radius: 50%; cursor: pointer; transition: 0.3s;">
                <i class="ri-arrow-left-s-line" style="font-size: 24px; color: #fc2779;"></i>
            </button>
            <button class="next-btn" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.8); border: none; padding: 15px; border-radius: 50%; cursor: pointer; transition: 0.3s;">
                <i class="ri-arrow-right-s-line" style="font-size: 24px; color: #fc2779;"></i>
            </button>
        </div>
    </div>
</section>

<!-- Top Categories (Circular) -->
<section class="categories-section" style="padding-bottom: 40px;">
    <div class="container">
        <div class="d-flex justify-between" style="overflow-x: auto; gap: 20px; padding: 10px 0;">
            <?php 
                $cats = [
                    ['name' => 'Offers', 'color' => '#ffeb3b', 'icon' => 'ri-percent-line'],
                    ['name' => 'Makeup', 'color' => '#ffcdd2', 'icon' => 'ri-brush-3-line'],
                    ['name' => 'Skin', 'color' => '#bbdefb', 'icon' => 'ri-sun-line'],
                    ['name' => 'Hair', 'color' => '#dcedc8', 'icon' => 'ri-scissors-cut-line'],
                    ['name' => 'Bath', 'color' => '#e1bee7', 'icon' => 'ri-drop-line'],
                    ['name' => 'Natural', 'color' => '#c8e6c9', 'icon' => 'ri-leaf-line'],
                    ['name' => 'Fragrance', 'color' => '#ffecb3', 'icon' => 'ri-mist-line'],
                    ['name' => 'Luxe', 'color' => '#cfd8dc', 'icon' => 'ri-vip-diamond-line']
                ];
                foreach($cats as $cat): 
            ?>
            <div onclick="filterProducts('category', '<?= $cat['name'] ?>')" class="cat-item text-center" style="min-width: 80px; text-decoration: none; color: inherit; display: block; cursor: pointer;">
                <div style="width: 70px; height: 70px; border-radius: 50%; background: <?= $cat['color'] ?>; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-weight: 700; border: 2px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    <i class="<?= $cat['icon'] ?>" style="font-size: 24px; color: #333;"></i>
                </div>
                <span style="font-size: 13px; font-weight: 600; color: var(--text-main);"><?= $cat['name'] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Top Brands Section -->
<section class="brands-section" style="padding: 40px 0; background: #fff;">
    <div class="container">
        <h3 class="section-title">Top Brands</h3>
        <div class="brands-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 20px;">
            <?php 
            $brands = ['Lakme', 'Maybelline', 'L\'Oreal', 'Nykaa', 'MAC', 'Huda', 'Clinique', 'Estee Lauder', 'Kay Beauty', 'Ordinary', 'Cetaphil', 'Neutrogena'];
            foreach($brands as $brand): 
            ?>
            <div onclick="filterProducts('brand', '<?= $brand ?>')" class="brand-item text-center" style="display: block; padding: 15px; border-radius: 8px; border: 1px solid #eee; transition: 0.3s ease; cursor: pointer; text-decoration: none; color: inherit;" onmouseover="this.style.borderColor='#fc2779'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.05)'" onmouseout="this.style.borderColor='#eee'; this.style.boxShadow='none'">
                <img src="https://placehold.co/100x50/white/333?text=<?= urlencode($brand) ?>" alt="<?= $brand ?>" style="margin: 0 auto; display: block;">
                <p style="margin-top: 10px; font-size: 12px; color: #888;">Up to 40% Off</p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Best Sellers Product Grid -->
<section class="products-section" style="padding: 40px 0; background-color: #f3f3f3;">
    <div class="container">
        <h3 class="section-title">Best Sellers</h3>
        
        <div id="home-product-grid" class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 25px;">
            <?php 
            // Limit to 8 products for homepage
            $count = 0;
            foreach($products as $product): 
                if($count >= 8) break;
                $count++;
            ?>
            <div class="product-card" style="background: white; border-radius: 8px; overflow: hidden; transition: transform 0.3s ease; position: relative; border: 1px solid #eee;">
                
                <!-- Tag -->
                <div style="position: absolute; top: 10px; left: 10px; background: #fff; padding: 2px 8px; font-size: 10px; font-weight: 700; border-radius: 2px; color: var(--primary-pink); z-index: 2;">BESTSELLER</div>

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
                        <span style="color: var(--primary-pink); font-size: 13px; font-weight: 600;"><?= $product['discount'] ?></span>
                        <?php endif; ?>
                    </div>
                
                    <form action="add_to_cart_action.php" method="POST">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-weight: 700;">ADD TO BAG</button> 
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
    </div>
</section>

<!-- Featured Single Banner -->
<section style="padding: 40px 0;">
    <div class="container">
        <div class="wide-banner" style="height: 300px; border-radius: 12px; display: flex; align-items: center; justify-content: flex-end; padding: 0 60px; color: white; background: url('assets/images/banner/banner2.png') no-repeat center center/cover;">
            <!-- Content overlaid or integrated in image -->
        </div>
    </div>
</section>

<!-- Editor's Choice -->
<section class="editors-choice" style="padding: 40px 0; background: #fff;">
    <div class="container">
        <h3 class="section-title">Editor's Choice</h3>
        <div class="d-flex justify-between" style="gap: 20px; overflow-x: scroll;">
             <?php for($j=1; $j<=4; $j++): ?>
                <div class="choice-card" style="min-width: 280px; flex: 1;">
                    <img src="https://placehold.co/400x250?text=Editor+Pick+<?= $j ?>" style="border-radius: 8px; margin-bottom: 10px; width: 100%;">
                    <h4 style="font-weight: 600; font-size: 16px;">Summer Essentials</h4>
                    <p style="color: #666; font-size: 14px;">Must-haves for the season</p>
                </div>
             <?php endfor; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
function filterProducts(type, value) {
    const grid = document.getElementById('home-product-grid');
    grid.style.opacity = '0.5';
    
    // Create form data
    let formData = new FormData();
    formData.append(type, value);
    
    fetch('fetch_products.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(html => {
        grid.innerHTML = html;
        grid.style.opacity = '1';
        
        // Scroll to grid smoothly
        document.querySelector('.products-section').scrollIntoView({ 
            behavior: 'smooth' 
        });
    })
    .catch(error => {
        console.error('Error:', error);
        grid.style.opacity = '1';
    });
}
</script>
