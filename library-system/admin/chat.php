<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$db = (new Database())->connect();

$stmt = $db->query("
    SELECT chat_threads.*, 
           users.first_name, users.last_name, users.email
    FROM chat_threads
    JOIN users ON chat_threads.user_id = users.id
    ORDER BY chat_threads.created_at DESC
");

$threads = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Chat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

</head>
<body class="container mt-5">

<h3 class="mb-4">💬 Chat Threads</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<div class="card shadow-sm p-3">
<table id="chatTable" class="table table-bordered table-striped">
<thead>
<tr>
<th>ID</th>
<th>User</th>
<th>Email</th>
<th>Created</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($threads as $thread): ?>
<tr>
<td><?= $thread['id'] ?></td>
<td><?= htmlspecialchars($thread['first_name'] . " " . $thread['last_name']) ?></td>
<td><?= htmlspecialchars($thread['email']) ?></td>
<td><?= $thread['created_at'] ?></td>
<td>
<a href="chat_view.php?thread=<?= $thread['id'] ?>" 
   class="btn btn-sm btn-primary">
Open
</a>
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
    $('#chatTable').DataTable({
        pageLength: 5,
        order: [[0, "desc"]]
    });
});
</script>

</body>
</html>