<?php
include 'includes/db_connect.php';

// Create cart_items table
$sql_cart = "CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql_cart) === TRUE) {
    echo "Table 'cart_items' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'cart_items': " . $conn->error . "<br>";
}

// Create wishlist table
$sql_wishlist = "CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql_wishlist) === TRUE) {
    echo "Table 'wishlist' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'wishlist': " . $conn->error . "<br>";
}

$conn->close();
?>
