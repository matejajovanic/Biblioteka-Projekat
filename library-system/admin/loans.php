<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$db = (new Database())->connect();

/* =========================
   RETURN BOOK
========================= */
if(isset($_GET['return'])){
    $loanId = $_GET['return'];

    // Uzmi loan
    $stmt = $db->prepare("SELECT * FROM loans WHERE id=?");
    $stmt->execute([$loanId]);
    $loan = $stmt->fetch(PDO::FETCH_ASSOC);

    if($loan && !$loan['return_date']){
        // Update loan
        $stmt = $db->prepare("UPDATE loans SET return_date=NOW(), status='returned' WHERE id=?");
        $stmt->execute([$loanId]);

        // Povećaj available_copies
        $stmt = $db->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id=?");
        $stmt->execute([$loan['book_id']]);
    }

    header("Location: loans.php");
    exit;
}

/* =========================
   FETCH LOANS
========================= */
$stmt = $db->query("
    SELECT loans.*, 
           users.first_name, users.last_name,
           books.title
    FROM loans
    JOIN users ON loans.user_id = users.id
    JOIN books ON loans.book_id = books.id
    ORDER BY loans.created_at DESC
");

$loans = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Loans</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

</head>
<body class="container mt-5">

<h3 class="mb-4">📦 All Loans</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<div class="card shadow-sm p-3">
<table id="loansTable" class="table table-bordered table-striped">
<thead>
<tr>
<th>ID</th>
<th>User</th>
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
<td><?= $loan['id'] ?></td>
<td><?= htmlspecialchars($loan['first_name'] . " " . $loan['last_name']) ?></td>
<td><?= htmlspecialchars($loan['title']) ?></td>
<td><?= $loan['loan_date'] ?></td>
<td><?= $loan['due_date'] ?></td>
<td>
<?php if($loan['return_date']): ?>
<span class="badge bg-success">Returned</span>
<?php else: ?>
<span class="badge bg-warning text-dark">Active</span>
<?php endif; ?>
</td>
<td>
<?php if(!$loan['return_date']): ?>
<a href="?return=<?= $loan['id'] ?>" 
   onclick="return confirm('Mark book as returned?')" 
   class="btn btn-sm btn-primary">
Return
</a>
<?php else: ?>
—
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#loansTable').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, "desc"]]
    });
});
</script>

</body>
</html>