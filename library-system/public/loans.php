<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$db = (new Database())->connect();

$stmt = $db->prepare("
    SELECT loans.*, books.title 
    FROM loans
    JOIN books ON loans.book_id = books.id
    WHERE loans.user_id = ?
    ORDER BY loans.loan_date DESC
");

$stmt->execute([$_SESSION['user']['id']]);
$loans = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Loans</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>📖 My Loans</h3>

<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<table class="table table-bordered">
<thead>
<tr>
<th>Book</th>
<th>Loan Date</th>
<th>Due Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php foreach($loans as $loan): ?>

<tr>
<td><?= htmlspecialchars($loan['title']) ?></td>
<td><?= $loan['loan_date'] ?></td>
<td><?= $loan['due_date'] ?></td>
<td>
<?php if($loan['status'] === 'active'): ?>
<span class="badge bg-success">Active</span>
<?php else: ?>
<span class="badge bg-secondary">Returned</span>
<?php endif; ?>
</td>
<td>
<?php if($loan['status'] === 'active'): ?>
<form method="POST" action="return.php">
<input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
<input type="hidden" name="book_id" value="<?= $loan['book_id'] ?>">
<button class="btn btn-sm btn-danger">Return</button>
</form>
<?php else: ?>
—
<?php endif; ?>
</td>
</tr>

<?php endforeach; ?>

</tbody>
</table>

</body>
</html>