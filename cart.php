<?php include 'includes/header.php'; ?>

<div class="container" style="margin-top: 30px; margin-bottom: 60px;">
    <?php 
    $total_price = 0;
    $discount_total = 0;
    $item_count = 0;
    
    $cart_data = []; // [product_id => quantity]

    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $sql_c = "SELECT * FROM cart_items WHERE user_id = $user_id";
        $res_c = $conn->query($sql_c);
        if ($res_c->num_rows > 0) {
            while($row = $res_c->fetch_assoc()) {
                $cart_data[$row['product_id']] = $row['quantity'];
            }
        }
    } else {
        if(isset($_SESSION['cart'])) {
            $cart_data = $_SESSION['cart'];
        }
    }

    $item_count = count($cart_data);
    ?>

    <h1 style="font-size: 24px; font-weight: 700; margin-bottom: 30px; text-transform: uppercase; letter-spacing: 0.5px;">My Bag <span style="font-size: 16px; color: #888; font-weight: 400;">(<?= $item_count ?> Items)</span></h1>
    
    <?php if($item_count > 0): ?>
    <div class="cart-layout d-flex" style="gap: 40px; align-items: flex-start; flex-wrap: wrap;">
        
        <!-- Cart Items (Left) -->
        <div class="cart-items" style="flex: 2; min-width: 300px;">
            <?php 
                foreach($cart_data as $pid => $qty):
                    // Skip if product not found
                    if(!isset($products[$pid])) continue;
                    $item = $products[$pid];
                    
                    $line_total = $item['price'] * $qty;
                    $total_price += $line_total;
                    if($item['original_price'] > $item['price']) {
                         $discount_total += ($item['original_price'] - $item['price']) * $qty;
                    }
            ?>
            <!-- Item -->
            <div class="cart-item d-flex" style="background: white; border: 1px solid #e1e1e1; padding: 20px; border-radius: 8px; margin-bottom: 20px; position: relative; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                <div class="item-img" style="width: 100px; height: 100px; margin-right: 20px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; background: #fff;">
                    <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                </div>
                
                <div class="item-details" style="flex: 1;">
                    <div class="d-flex justify-between" style="margin-bottom: 5px;">
                        <h4 style="font-size: 16px; font-weight: 600; color: #333; line-height: 1.4; padding-right: 30px;"><?= $item['name'] ?></h4>
                    </div>
                    
                    <p style="font-size: 13px; color: #666; margin-bottom: 15px;">Size: Standard</p>
                    
                    <div class="qty-price d-flex justify-between align-center text-wrap-mobile" style="flex-wrap: wrap; gap: 15px;">
                        <!-- Quantity Selector -->
                        <div class="qty-selector d-flex align-center" style="border: 1px solid #ddd; border-radius: 4px; overflow: hidden;">
                            <form action="update_cart_action.php" method="POST" style="display: block;">
                                <input type="hidden" name="action" value="decrease">
                                <input type="hidden" name="product_id" value="<?= $pid ?>">
                                <button type="submit" style="padding: 5px 12px; background: #f9f9f9; border: none; border-right: 1px solid #ddd; cursor: pointer; font-size: 16px; color: #555;">−</button>
                            </form>
                            
                            <span style="padding: 5px 15px; font-weight: 600; font-size: 14px; min-width: 30px; text-align: center;"><?= $qty ?></span>
                            
                            <form action="update_cart_action.php" method="POST" style="display: block;">
                                <input type="hidden" name="action" value="increase">
                                <input type="hidden" name="product_id" value="<?= $pid ?>">
                                <button type="submit" style="padding: 5px 12px; background: #f9f9f9; border: none; border-left: 1px solid #ddd; cursor: pointer; font-size: 16px; color: #555;">+</button>
                            </form>
                        </div>

                        <!-- Price Block -->
                        <div class="price-block text-right">
                             <div style="font-weight: 700; font-size: 18px;">₹<?= $item['price'] * $qty ?></div>
                             <?php if($item['original_price'] > $item['price']): ?>
                             <div style="font-size: 12px; color: #888;">
                                 <span style="text-decoration: line-through;">₹<?= $item['original_price'] * $qty ?></span>
                                 <span style="color: green; margin-left: 5px;">Saved ₹<?= ($item['original_price'] - $item['price']) * $qty ?></span>
                             </div>
                             <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Remove Button -->
                <form action="update_cart_action.php" method="POST" style="position: absolute; top: 15px; right: 15px;">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="<?= $pid ?>">
                    <button type="submit" style="border: none; background: none; color: #999; cursor: pointer; padding: 5px;" title="Remove Item">
                        <i class="ri-delete-bin-line" style="font-size: 20px; transition: color 0.3s;" onmouseover="this.style.color='#fc2779'" onmouseout="this.style.color='#999'"></i>
                    </button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Summary (Right) -->
        <div class="cart-summary" style="flex: 1; background: #fff; padding: 25px; border-radius: 8px; border: 1px solid #e1e1e1; position: sticky; top: 100px; min-width: 300px; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
            <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 20px; text-transform: uppercase; color: #333; border-bottom: 1px solid #eee; padding-bottom: 15px;">Payment Details</h4>
            
            <div class="summary-details" style="margin-bottom: 20px;">
                <div class="summary-row d-flex justify-between" style="margin-bottom: 12px; font-size: 14px; color: #555;">
                    <span>Bag Total</span>
                    <span>₹<?= $total_price + $discount_total ?></span>
                </div>
                 <div class="summary-row d-flex justify-between" style="margin-bottom: 12px; font-size: 14px; color: #555;">
                    <span>Bag Discount</span>
                    <span style="color: green; font-weight: 500;">- ₹<?= $discount_total ?></span>
                </div>
                 <div class="summary-row d-flex justify-between" style="margin-bottom: 12px; font-size: 14px; color: #555; padding-bottom: 15px; border-bottom: 1px dashed #ddd;">
                    <span>Shipping</span>
                    <span style="color: green; font-weight: 500;">FREE</span>
                </div>
                
                <div class="summary-total d-flex justify-between align-center" style="margin-top: 15px; margin-bottom: 25px;">
                    <span style="font-weight: 700; font-size: 16px;">Grand Total</span>
                    <span style="font-weight: 800; font-size: 22px; color: #fc2779;">₹<?= $total_price ?></span>
                </div>
            </div>

            <!-- Coupon -->
            <div class="coupon-section" style="margin-bottom: 25px;">
                 <div style="font-size: 12px; font-weight: 600; margin-bottom: 5px; text-transform: uppercase; color: #888;">Have a coupon?</div>
                 <div style="display: flex; gap: 0;">
                    <input type="text" placeholder="Enter Coupon Code" style="flex: 1; padding: 12px; border: 1px solid #ddd; border-right: none; border-radius: 4px 0 0 4px; outline: none;">
                    <button style="background: #333; color: white; border: none; padding: 0 20px; border-radius: 0 4px 4px 0; font-weight: 600; cursor: pointer; font-size: 12px;">APPLY</button>
                </div>
            </div>
            
            <a href="checkout.php" class="btn btn-primary" style="display: block; width: 100%; text-align: center; padding: 15px; font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 10px rgba(252, 39, 121, 0.3);">
                Proceed to Checkout <i class="ri-arrow-right-line" style="vertical-align: middle;"></i>
            </a>
            
            <!-- Trust Badges -->
            <div class="trust-icons d-flex justify-center gap-10" style="margin-top: 25px; color: #888; border-top: 1px solid #eee; padding-top: 20px;">
                <div class="text-center" style="padding: 0 10px;">
                     <i class="ri-secure-payment-fill" style="font-size: 20px; display: block; margin-bottom: 5px;"></i>
                     <span style="font-size: 10px; display: block;">100% Secure</span>
                </div>
                 <div class="text-center" style="padding: 0 10px;">
                     <i class="ri-shield-check-fill" style="font-size: 20px; display: block; margin-bottom: 5px;"></i>
                     <span style="font-size: 10px; display: block;">Authentic</span>
                </div>
            </div>
        </div>
    </div>
    
    <?php else: ?>
    <!-- Empty Cart State -->
    <div class="empty-cart text-center" style="padding: 80px 20px; background: white; border-radius: 8px; border: 1px solid #e1e1e1;">
        <div style="margin-bottom: 20px;">
            <i class="ri-shopping-bag-3-fill" style="font-size: 80px; color: #eee;"></i>
        </div>
        <h2 style="font-size: 24px; font-weight: 700; margin-bottom: 10px; color: #333;">Your shopping bag is empty!</h2>
        <p style="color: #666; margin-bottom: 30px;">This feels too light. Let's add some beauty essentials.</p>
        <a href="index.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 16px;">START SHOPPING</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
