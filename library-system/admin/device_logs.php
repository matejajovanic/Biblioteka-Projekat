<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$db = (new Database())->connect();

$stmt = $db->query("
    SELECT dl.*, u.first_name, u.last_name, u.email
    FROM device_logs dl
    LEFT JOIN users u ON dl.user_id = u.id
    ORDER BY dl.accessed_at DESC
");

$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Device Logs</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>📱 Device Access Logs</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<table id="logsTable" class="table table-bordered table-striped">
<thead>
<tr>
<th>User</th>
<th>Email</th>
<th>IP</th>
<th>Country</th>
<th>City</th>
<th>ISP</th>
<th>Device</th>
<th>OS</th>
<th>Browser</th>
<th>Date</th>
</tr>
</thead>
<tbody>

<?php foreach($logs as $log): ?>
<tr>
<td><?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?></td>
<td><?= htmlspecialchars($log['email']) ?></td>
<td><?= $log['ip_address'] ?></td>
<td><?= $log['country'] ?></td>
<td><?= $log['city'] ?></td>
<td><?= $log['isp'] ?></td>
<td><?= $log['device_type'] ?></td>
<td><?= $log['os'] ?></td>
<td><?= $log['browser'] ?></td>
<td><?= $log['accessed_at'] ?></td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#logsTable').DataTable();
});
</script>

</body>
</html>