<?php
include 'connect.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("DELETE FROM collection_of_books WHERE book_ID = ?");
    $stmt->bind_param("i", $id);
    echo $stmt->execute() ? "✅ Book deleted successfully!" : "❌ Error deleting book!";
    $stmt->close();
} else {
    echo "⚠️ Invalid book ID!";
}

$conn->close();
?>
