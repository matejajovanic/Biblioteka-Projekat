<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$db = (new Database())->connect();
$stmt = $db->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

</head>
<body class="container mt-5">

<h3 class="mb-4">📚 All Books</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<div class="card shadow-sm p-3">
<table id="booksTable" class="table table-bordered table-striped">
<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>ISBN</th>
<th>Available</th>
<th>Total</th>
</tr>
</thead>

<tbody>
<?php foreach($books as $book): ?>
<tr>
<td><?= $book['id'] ?></td>
<td><?= htmlspecialchars($book['title']) ?></td>
<td><?= htmlspecialchars($book['author']) ?></td>
<td><?= htmlspecialchars($book['isbn']) ?></td>
<td><?= $book['available_copies'] ?></td>
<td><?= $book['total_copies'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#booksTable').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, "desc"]]
    });
});
</script>

</body>
</html>