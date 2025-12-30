<?php include 'includes/header.php'; ?>

<div class="container" style="padding: 60px 0; text-align: center;">
    
    <?php
    $order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    ?>
    
    <div style="max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 8px; border: 1px solid #eee; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
        <i class="ri-checkbox-circle-fill" style="font-size: 80px; color: #43a047; margin-bottom: 20px;"></i>
        <h1 style="font-size: 28px; font-weight: 700; color: #333; margin-bottom: 10px;">Order Placed Successfully!</h1>
        <p style="font-size: 16px; color: #666; margin-bottom: 30px;">Thank you for your purchase. Your order #<?= $order_id ?> has been confirmed.</p>
        
        <div style="margin-bottom: 30px;">
            <a href="index.php" class="btn btn-primary" style="padding: 12px 30px; font-weight: 600;">CONTINUE SHOPPING</a>
        </div>
        
        <p style="font-size: 13px; color: #999;">A confirmation email has been sent to you.</p>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
