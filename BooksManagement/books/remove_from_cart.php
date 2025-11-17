<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request";
    exit;
}

if (!isset($_POST['cart_id'])) {
    echo "Missing cart_id";
    exit;
}

$cart_id = intval($_POST['cart_id']);

$stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ?");
$stmt->bind_param("i", $cart_id);

if ($stmt->execute()) {
    echo "Removed from Cart";
} else {
    echo "Delete failed: " . $conn->error;
}
$stmt->close();
$conn->close();
