<?php
include 'includes/db_connect.php';

// Create admins table
$sql_admins = "CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql_admins) === TRUE) {
    echo "Table 'admins' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'admins': " . $conn->error . "<br>";
}

$conn->close();
?>
