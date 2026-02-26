<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$db = (new Database())->connect();

/* =========================
   BLOCK / UNBLOCK USER
========================= */
if(isset($_GET['block'])){
    $stmt = $db->prepare("UPDATE users SET is_blocked=1 WHERE id=?");
    $stmt->execute([$_GET['block']]);
    header("Location: users.php");
    exit;
}

if(isset($_GET['unblock'])){
    $stmt = $db->prepare("UPDATE users SET is_blocked=0 WHERE id=?");
    $stmt->execute([$_GET['unblock']]);
    header("Location: users.php");
    exit;
}

$stmt = $db->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

</head>
<body class="container mt-5">

<h3 class="mb-4">👥 All Users</h3>

<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<div class="card shadow-sm p-3">
<table id="usersTable" class="table table-bordered table-striped">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($users as $user): ?>
<tr>
<td><?= $user['id'] ?></td>
<td><?= htmlspecialchars($user['first_name']) ?> <?= htmlspecialchars($user['last_name']) ?></td>
<td><?= htmlspecialchars($user['email']) ?></td>
<td>
<span class="badge bg-info">
<?= htmlspecialchars($user['role']) ?>
</span>
</td>
<td>
<?= $user['is_blocked'] 
    ? '<span class="badge bg-danger">Blocked</span>' 
    : '<span class="badge bg-success">Active</span>' ?>
</td>
<td>
<?php if(!$user['is_blocked']): ?>
<a href="?block=<?= $user['id'] ?>" 
   onclick="return confirm('Block this user?')" 
   class="btn btn-sm btn-danger">
Block
</a>
<?php else: ?>
<a href="?unblock=<?= $user['id'] ?>" 
   onclick="return confirm('Unblock this user?')" 
   class="btn btn-sm btn-success">
Unblock
</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#usersTable').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, "desc"]]
    });
});
</script>

</body>
</html>