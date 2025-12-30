<?php
include 'includes/db_connect.php';

// Create orders table
$sql_orders = "CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `shipping_address` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql_orders) === TRUE) {
    echo "Table 'orders' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'orders': " . $conn->error . "<br>";
}

// Create order_items table
$sql_order_items = "CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price_at_purchase` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql_order_items) === TRUE) {
    echo "Table 'order_items' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'order_items': " . $conn->error . "<br>";
}

$conn->close();
?>
