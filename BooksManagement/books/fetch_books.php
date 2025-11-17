<?php
include 'connect.php';
header('Content-Type: application/json');


$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;


$sql = "SELECT * FROM collection_of_books ORDER BY book_ID DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();


$totalBooks = $conn->query("SELECT COUNT(*) AS total FROM collection_of_books")->fetch_assoc()['total'];
$totalPages = max(1, (int)ceil($totalBooks / $limit));

$table = '
<table class="min-w-full border border-gray-200">
  <thead class="bg-blue-600 text-white">
    <tr>
      <th class="py-3 px-4 text-left">ID</th>
      <th class="py-3 px-4 text-left">Author</th>
      <th class="py-3 px-4 text-left">Born Date</th>
      <th class="py-3 px-4 text-left">Gender</th>
      <th class="py-3 px-4 text-left">Book Name</th>
      <th class="py-3 px-4 text-left">Price</th>
      <th class="py-3 px-4 text-left">Publish Date</th>
      <th class="py-3 px-4 text-center">Actions</th>
    </tr>
  </thead>
  <tbody>
';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      
        $id = htmlspecialchars($row['book_ID']);
        $author = htmlspecialchars($row['author_name'] ?? $row['Author'] ?? '');
        $born = htmlspecialchars($row['born_date']);
        $gender = htmlspecialchars($row['gender']);
        $book = htmlspecialchars($row['book_name']);
        $price = htmlspecialchars($row['price']);
        $pub = htmlspecialchars($row['publish_date']);

        $table .= "
        <tr class='border-b hover:bg-gray-50'>
          <td class='py-2 px-4'>{$id}</td>
          <td class='py-2 px-4 editable author_name'>{$author}</td>
          <td class='py-2 px-4 editable born_date'>{$born}</td>
          <td class='py-2 px-4 editable gender'>{$gender}</td>
          <td class='py-2 px-4 editable book_name font-medium'>{$book}</td>
          <td class='py-2 px-4 editable price'>\$ {$price}</td>
          <td class='py-2 px-4 editable publish_date'>{$pub}</td>
          <td class='py-2 px-4 text-center space-x-2'>
            <button class='edit-btn text-indigo-600 hover:text-indigo-800 font-semibold'>Edit</button>
            <button data-id='{$id}' class='save-btn hidden text-green-600 hover:text-green-800 font-semibold'>Save</button>
            <button data-id='{$id}' class='delete-btn text-red-600 hover:text-red-800 font-semibold'>Delete</button>
            <button data-id='{$id}' class='add-cart-btn text-blue-600 hover:text-blue-800 font-semibold'>Add to Cart</button>
          </td>
        </tr>";
    }
} else {
    $table .= "<tr><td colspan='8' class='text-center py-4'>No books found</td></tr>";
}

$table .= "</tbody></table>";


$pagination = '<div class="flex justify-center items-center space-x-2 mt-6">';
if ($page > 1) {
    $pagination .= "<button data-page='".($page-1)."' class='page-link px-3 py-1 rounded bg-gray-200 hover:bg-gray-300'>&laquo; Previous</button>";
} else {
    $pagination .= "<button disabled class='px-3 py-1 rounded bg-gray-100 text-gray-400 cursor-not-allowed'>&laquo; Previous</button>";
}
$pagination .= "<span class='px-4 py-1 bg-blue-600 text-white rounded'>{$page} / {$totalPages}</span>";
if ($page < $totalPages) {
    $pagination .= "<button data-page='".($page+1)."' class='page-link px-3 py-1 rounded bg-gray-200 hover:bg-gray-300'>Next &raquo;</button>";
} else {
    $pagination .= "<button disabled class='px-3 py-1 rounded bg-gray-100 text-gray-400 cursor-not-allowed'>Next &raquo;</button>";
}
$pagination .= '</div>';

echo json_encode(['table'=>$table, 'pagination'=>$pagination]);
$conn->close();
