<?php 
include 'includes/header.php'; 

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php?redirect=checkout.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_data = [];
$total_price = 0;

// Fetch Cart
$sql_c = "SELECT ci.*, p.name, p.price, p.image FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.user_id = $user_id";
$res_c = $conn->query($sql_c);

if ($res_c->num_rows > 0) {
    while($row = $res_c->fetch_assoc()) {
        $cart_data[] = $row;
        $total_price += $row['price'] * $row['quantity'];
    }
}

if (count($cart_data) == 0) {
    echo "<script>alert('Your cart is empty'); window.location.href='index.php';</script>";
    exit;
}
?>

<div class="container" style="max-width: 900px; margin-top: 30px; margin-bottom: 60px;">
    
    <form action="place_order_action.php" method="POST">
    <div class="checkout-layout d-flex" style="gap: 30px; align-items: flex-start;">
        
        <!-- Left: Steps -->
        <div class="checkout-steps" style="flex: 2;">
            
            <!-- Step 1: Login (Done) -->
            <div class="step-card" style="background: white; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 20px; overflow: hidden;">
                <div class="step-header" style="background: #f3f3f3; padding: 15px 20px; border-bottom: 1px solid #ddd;">
                    <h4 style="font-size: 16px; font-weight: 700; color: #333;"><i class="ri-check-line" style="background: green; color: white; border-radius: 50%; padding: 2px;"></i> 1. Login</h4>
                </div>
                <div class="step-body" style="padding: 20px;">
                    <p style="font-size: 14px; color: #555;">Logged in as <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></p>
                </div>
            </div>

            <!-- Step 2: Address (Active) -->
            <div class="step-card active" style="background: white; border: 1px solid #fc2779; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(252, 39, 121, 0.1);">
                <div class="step-header" style="background: #fc2779; padding: 15px 20px; color: white;">
                    <h4 style="font-size: 16px; font-weight: 700;">2. Shipping Address</h4>
                </div>
                <div class="step-body" style="padding: 25px;">
                    <div class="form-group d-flex gap-10" style="margin-bottom: 15px;">
                        <input type="text" name="first_name" required placeholder="First Name" style="flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
                        <input type="text" name="last_name" required placeholder="Last Name" style="flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                     <div class="form-group" style="margin-bottom: 15px;">
                        <input type="text" name="pincode" required placeholder="Pincode" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div class="form-group d-flex gap-10" style="margin-bottom: 15px;">
                        <input type="text" name="address_line1" required placeholder="House No, Building Name" style="flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
                        <input type="text" name="address_line2" required placeholder="Road Name, Area, Colony" style="flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                     <div class="form-group" style="margin-bottom: 20px;">
                        <textarea name="notes" placeholder="Any additional notes..." style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; height: 80px;"></textarea>
                    </div>
                </div>
            </div>

             <!-- Step 3: Payment (Pending) -->
            <div class="step-card" style="background: white; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 20px;">
                <div class="step-header" style="background: #f9f9f9; padding: 15px 20px; border-bottom: 1px solid #ddd;">
                    <h4 style="font-size: 16px; font-weight: 700; color: #555;">3. Payment Method</h4>
                </div>
                <div class="step-body" style="padding: 20px;">
                    <label style="display: block; margin-bottom: 10px;">
                        <input type="radio" name="payment_method" value="cod" checked> Cash on Delivery
                    </label>
                    <label style="display: block; color: #888;">
                        <input type="radio" name="payment_method" value="online" disabled> Online Payment (Coming Soon)
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 18px; font-weight: 700;">PLACE ORDER</button>

        </div>

         <!-- Right: Summary -->
         <div class="checkout-summary" style="flex: 1; background: white; border: 1px solid #e1e1e1; padding: 20px; border-radius: 8px; position: sticky; top: 100px;">
              <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 20px; text-transform: uppercase;">Order Summary</h4>
               <div class="summary-items" style="margin-bottom: 20px;">
                   <?php foreach($cart_data as $item): ?>
                    <div class="d-flex justify-between align-center" style="margin-bottom: 10px; font-size: 13px;">
                        <span><?= substr($item['name'], 0, 20) ?>... x <?= $item['quantity'] ?></span>
                        <span>₹<?= $item['price'] * $item['quantity'] ?></span>
                    </div>
                   <?php endforeach; ?>
               </div>
               <div class="summary-total d-flex justify-between" style="border-top: 1px dashed #ccc; padding-top: 15px; margin-top: 10px; font-weight: 700; font-size: 16px;">
                    <span>Total Payable</span>
                    <span>₹<?= $total_price ?></span>
               </div>
         </div>

    </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
