<?php
include 'connect.php'; 
header('Content-Type: text/html; charset=utf-8');


$user_id = 1;


$cols = [];
if ($res = $conn->query("SHOW COLUMNS FROM cart")) {
    while ($row = $res->fetch_assoc()) {
        $cols[] = $row['Field'];
    }
    $res->free();
} else {
    die("Failed to inspect cart table: " . $conn->error);
}

$has_user = in_array('user_id', $cols);
$bookCol = in_array('book_ID', $cols) ? 'book_ID' : (in_array('book_id', $cols) ? 'book_id' : null);

if (!$has_user) {
    
    echo "<p style='color:darkred'>Fatal: cart table is missing required column <code>user_id</code>. 
          Run: <code>ALTER TABLE cart ADD COLUMN user_id INT NOT NULL AFTER cart_id;</code></p>";
    $conn->close();
    exit;
}

if (!$bookCol) {
    echo "<p style='color:darkred'>Fatal: cart table is missing a book id column (expected book_ID or book_id).
          Please add one or rename your existing column to <code>book_ID</code>.</p>";
    $conn->close();
    exit;
}


$sql = "
    SELECT c.cart_id, b.book_name, b.price
    FROM cart c
    JOIN collection_of_books b ON c.{$bookCol} = b.book_ID
    WHERE c.user_id = ?
";


$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param('i', $user_id);

if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

$result = $stmt->get_result();

echo "<h2 class='text-xl font-bold mb-4'>🛒 Your Cart</h2>";

if ($result->num_rows > 0) {
    echo "<table class='min-w-full border border-gray-200'>
            <tr class='bg-gray-200'>
                <th class='p-2'>Book</th>
                <th class='p-2'>Price</th>
                <th class='p-2'>Action</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        $name = htmlspecialchars($row['book_name']);
        $price = htmlspecialchars($row['price']);
        $cart_id = (int)$row['cart_id'];
        echo "<tr>
                <td class='p-2'>{$name}</td>
                <td class='p-2'>\$ {$price}</td>
                <td class='p-2'>
                    <button data-id='{$cart_id}' class='remove-cart-btn text-red-600'>Remove</button>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p class='text-gray-600'>Cart is empty.</p>";
}

$stmt->close();
$conn->close();
?>
