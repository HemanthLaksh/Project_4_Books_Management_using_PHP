<?php
include 'connect.php';
ini_set('display_errors',1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request";
    exit;
}

if (!isset($_POST['book_ID'])) {
    echo "Missing book_ID";
    exit;
}

$book_ID = intval($_POST['book_ID']);
$user_id = 1; 

$chkBook = $conn->prepare("SELECT book_ID FROM collection_of_books WHERE book_ID = ?");
$chkBook->bind_param("i", $book_ID);
$chkBook->execute();
$bkRes = $chkBook->get_result();
if ($bkRes->num_rows === 0) {
    echo "Book not found";
    exit;
}
$chkBook->close();

$check = $conn->prepare("SELECT cart_id FROM cart WHERE user_id = ? AND book_ID = ?");
$check->bind_param("ii", $user_id, $book_ID);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    echo "Already in Cart";
    exit;
}
$check->close();

$ins = $conn->prepare("INSERT INTO cart (user_id, book_ID) VALUES (?, ?)");
$ins->bind_param("ii", $user_id, $book_ID);
if ($ins->execute()) {
    echo "Added to Cart";
} else {
    echo "DB Insert failed: " . $conn->error;
}
$ins->close();
$conn->close();
