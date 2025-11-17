<?php
include 'connect.php';

if (!empty($_POST)) {
    $author = $conn->real_escape_string($_POST['author_name']);
    $born = $conn->real_escape_string($_POST['born_date']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $book = $conn->real_escape_string($_POST['book_name']);
    $price = $conn->real_escape_string($_POST['price']);
    $publish = $conn->real_escape_string($_POST['publish_date']);

    $sql = "INSERT INTO collection_of_books (author_name, born_date, gender, book_name, price, publish_date)
            VALUES ('$author', '$born', '$gender', '$book', '$price', '$publish')";

    echo $conn->query($sql) ? "✅ Book added successfully!" : "❌ Error: " . $conn->error;
}
$conn->close();
?>
