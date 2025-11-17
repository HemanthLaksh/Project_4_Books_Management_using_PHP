<?php
include 'connect.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $author = $conn->real_escape_string($_POST['author_name']);
    $born = $conn->real_escape_string($_POST['born_date']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $book = $conn->real_escape_string($_POST['book_name']);
    $price = $conn->real_escape_string($_POST['price']);
    $publish = $conn->real_escape_string($_POST['publish_date']);

    $sql = "UPDATE collection_of_books SET 
            author_name='$author',
            born_date='$born',
            gender='$gender',
            book_name='$book',
            price='$price',
            publish_date='$publish'
            WHERE book_ID=$id";

    echo $conn->query($sql) ? "✅ Book updated successfully!" : "❌ Error updating book: " . $conn->error;
} else {
    echo "⚠️ No ID received!";
}

$conn->close();
?>
