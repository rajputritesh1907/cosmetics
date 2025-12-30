<?php
include __DIR__ . '/db_connect.php';

$products = [];
$sql = "SELECT * FROM products";
if ($conn) {
    if ($result = $conn->query($sql)) {
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $products[$row['id']] = $row;
                // Calculate discount string dynamically if needed
                if (isset($row['original_price']) && $row['original_price'] > $row['price']) {
                     $percent = round((($row['original_price'] - $row['price']) / $row['original_price']) * 100);
                     $products[$row['id']]['discount'] = $percent . '% Off';
                } else {
                     $products[$row['id']]['discount'] = null;
                }
            }
        }
    } else {
        error_log("Query failed: " . $conn->error);
        if (ini_get('display_errors')) {
            echo "Query failed: " . $conn->error;
        }
    }
} else {
    error_log("Database connection variable $conn is not set.");
}
?>