<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id > 0) {
    $conn->query("DELETE FROM products WHERE id = $id");
}

header("Location: products.php");
exit;
?>
