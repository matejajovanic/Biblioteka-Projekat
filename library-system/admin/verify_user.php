<?php
require_once "auth.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Book.php";

if(!isset($_GET['id'])){
    die("User not found");
}

$db = (new Database())->connect();
$bookModel = new Book($db);

$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_GET['id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){
    die("User not found");
}

// Aktivne pozajmice korisnika
$stmt = $db->prepare("
    SELECT loans.*, books.title 
    FROM loans
    JOIN books ON loans.book_id = books.id
    WHERE loans.user_id=? AND loans.status='active'
");
$stmt->execute([$user['id']]);
$activeLoans = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sve knjige za izdavanje
$stmt = $db->query("SELECT * FROM books WHERE available_copies > 0 ORDER BY title ASC");
$availableBooks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<h3>👤 Member Information</h3>

<div class="card p-4 mb-4 shadow">
<h4><?= htmlspecialchars($user['first_name']) ?> <?= htmlspecialchars($user['last_name']) ?></h4>
<p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
<p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
<p><strong>Status:</strong> <?= $user['is_blocked'] ? '<span class="text-danger">Blocked</span>' : '<span class="text-success">Active</span>' ?></p>
</div>

<hr>

<h4>📖 Active Loans</h4>

<?php if(empty($activeLoans)): ?>
<p>No active loans.</p>
<?php else: ?>
<table class="table table-bordered">
<tr>
<th>Book</th>
<th>Loan Date</th>
<th>Due Date</th>
</tr>
<?php foreach($activeLoans as $loan): ?>
<tr>
<td><?= htmlspecialchars($loan['title']) ?></td>
<td><?= $loan['loan_date'] ?></td>
<td><?= $loan['due_date'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<hr>

<?php if(!$user['is_blocked']): ?>

<h4>➕ Issue New Book</h4>

<form method="POST" action="issue_book.php">
<input type="hidden" name="user_id" value="<?= $user['id'] ?>">

<select name="book_id" class="form-control mb-2" required>
<option value="">Select book</option>
<?php foreach($availableBooks as $book): ?>
<option value="<?= $book['id'] ?>">
<?= htmlspecialchars($book['title']) ?> (<?= $book['available_copies'] ?> available)
</option>
<?php endforeach; ?>
</select>

<button class="btn btn-success">Issue Book</button>
</form>

<?php else: ?>
<div class="alert alert-danger">
User is blocked and cannot borrow books.
</div>
<?php endif; ?>

</body>
</html>