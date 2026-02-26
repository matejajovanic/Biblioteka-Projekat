<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Book.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$db = (new Database())->connect(); // ISPRAVLJENO
$bookModel = new Book($db);
$books = $bookModel->getAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>📚 Available Books</h3>

<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<div class="row">

<?php foreach($books as $book): ?>

<div class="col-md-4">
<div class="card mb-4 shadow-sm">
<div class="card-body text-center">

<h5><?= htmlspecialchars($book['title']) ?></h5>
<p class="text-muted"><?= htmlspecialchars($book['author']) ?></p>

<?php
// QR sada vodi na detalje knjige
$bookUrl = "http://localhost/library-system/public/book.php?id=" . $book['id'];
?>

<img 
src="https://quickchart.io/qr?size=150&text=<?= urlencode($bookUrl) ?>" 
class="mb-3">

<p>
<small class="text-muted">
Available: <?= $book['available_copies'] ?> / <?= $book['total_copies'] ?>
</small>
</p>

<?php if($book['available_copies'] > 0): ?>
<form method="POST" action="borrow.php">
<input type="hidden" name="book_id" value="<?= $book['id'] ?>">
<button class="btn btn-success w-100">Borrow</button>
</form>
<?php else: ?>
<button class="btn btn-secondary w-100" disabled>Not Available</button>
<?php endif; ?>

</div>
</div>
</div>

<?php endforeach; ?>

</div>

</body>
</html>