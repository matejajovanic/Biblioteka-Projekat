<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Book.php";

if(!isset($_GET['id'])){
    die("Book not found.");
}

$db = (new Database())->connect();
$bookModel = new Book($db);

$book = $bookModel->getById($_GET['id']);

if(!$book){
    die("Book not found.");
}

// Ako je kliknuto Reserve
if(isset($_POST['reserve']) && isset($_SESSION['user'])){
    $bookModel->reserve($_SESSION['user']['id'], $book['id']);
    $message = "Reservation sent successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?= htmlspecialchars($book['title']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<a href="books.php" class="btn btn-secondary mb-3">Back</a>

<div class="card p-4">
<h3><?= htmlspecialchars($book['title']) ?></h3>

<p><strong>Author:</strong> <?= htmlspecialchars($book['author']) ?></p>
<p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></p>
<p><strong>Publisher:</strong> <?= htmlspecialchars($book['publisher']) ?></p>
<p><strong>Year:</strong> <?= htmlspecialchars($book['publish_year']) ?></p>
<p><strong>Available:</strong> <?= $book['available_copies'] ?> / <?= $book['total_copies'] ?></p>

<hr>

<?php if(isset($message)): ?>
<div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<?php if(isset($_SESSION['user'])): ?>

<?php if($book['available_copies'] > 0): ?>
<form method="POST" action="borrow.php" class="mb-2">
<input type="hidden" name="book_id" value="<?= $book['id'] ?>">
<button class="btn btn-success w-100">Borrow Now</button>
</form>
<?php endif; ?>

<form method="POST">
<button name="reserve" class="btn btn-warning w-100">Reserve Book</button>
</form>

<?php else: ?>
<p>Please login to borrow or reserve.</p>
<?php endif; ?>

</div>

</body>
</html>