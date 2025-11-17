<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Library Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-50 text-gray-800">
<div class="max-w-6xl mx-auto p-6">
  <h2 class="text-3xl font-bold mb-6 text-center">📚 Library Management</h2>


  <div class="bg-white p-6 rounded-lg shadow-lg mb-6">
    <h3 class="text-xl font-semibold mb-4 text-blue-600">Add a New Book</h3>
    <form id="addBookForm" class="grid md:grid-cols-2 gap-4">
      <input type="text" name="author_name" placeholder="Author Name" required class="p-3 border rounded-lg">
      <input type="date" name="born_date" required class="p-3 border rounded-lg">
      <select name="gender" required class="p-3 border rounded-lg">
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
      </select>
      <input type="text" name="book_name" placeholder="Book Name" required class="p-3 border rounded-lg">
      <input type="number" name="price" placeholder="Price" required class="p-3 border rounded-lg">
      <input type="date" name="publish_date" required class="p-3 border rounded-lg">
      <button type="submit" class="col-span-2 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
        ➕ Add Book
      </button>
    </form>
  </div>

 
  <div id="bookTable" class="overflow-x-auto shadow-lg rounded-lg bg-white"></div>
  <div id="pagination" class="flex justify-center mt-6 space-x-2"></div>
</div>

<div id="cartContainer" class="mt-10"></div>


<script>
$(function () {
  function loadBooks(page = 1) {
    $.get('fetch_books.php', { page: page }, function (data) {
      try {
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        $('#bookTable').html(res.table);
        $('#pagination').html(res.pagination);
      } catch (e) {
        console.error('Invalid fetch_books response', data, e);
      }
    });
  }

  function loadCart() {
    $.get('fetch_cart.php', function (html) {
      $('#cartContainer').html(html);
    });
  }

  loadBooks();
  loadCart();


  $(document).on('click', '.page-link', function () {
    loadBooks($(this).data('page'));
  });


  $(document).on('click', '.add-cart-btn', function () {
    let bookID = $(this).data('id');
    if (!bookID) {
      alert('Missing book id');
      return;
    }

    $.post('add_to_cart.php', { book_ID: bookID }, function (resp) {
      alert(resp);
      loadCart();
    }).fail(function (xhr) {
      console.error('add_to_cart failed', xhr.responseText);
      alert('Request failed: ' + xhr.responseText);
    });
  });

  $(document).on('click', '.remove-cart-btn', function () {
    let cartID = $(this).data('id');
    if (!cartID) { alert('Missing cart id'); return; }
    $.post('remove_from_cart.php', { cart_id: cartID }, function (resp) {
      alert(resp);
      loadCart();
    }).fail(function (xhr) {
      alert('Request failed: ' + xhr.responseText);
    });
  });

 
  $(document).on('click', '.delete-btn', function () {
    if (!confirm('Are you sure?')) return;
    let id = $(this).data('id');
    $.post('delete_book.php', { id: id }, function (resp) {
      alert(resp);
      loadBooks();
      loadCart();
    });
  });


  $(document).on('click', '.save-btn', function () {
    let row = $(this).closest('tr');
    let id = $(this).data('id');
    let data = {
      id: id,
      author_name: row.find('.author_name').text().trim(),
      born_date: row.find('.born_date').text().trim(),
      gender: row.find('.gender').text().trim(),
      book_name: row.find('.book_name').text().trim(),
      price: row.find('.price').text().replace('$','').trim(),
      publish_date: row.find('.publish_date').text().trim()
    };
    $.post('update_book.php', data, function (resp) {
      alert(resp);
      loadBooks();
      loadCart();
    });
  });

});
</script>

</body>
</html>
