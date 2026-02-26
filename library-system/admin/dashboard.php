<?php
require_once __DIR__ . "/../config/config.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>⚙ Admin Panel</h3>

<a href="verify_user.php" class="btn btn-primary mb-2">Scan Member QR</a>
<a href="users.php" class="btn btn-info mb-2">All Users</a>
<a href="loans.php" class="btn btn-warning mb-2">All Loans</a>
<a href="books.php" class="btn btn-success mb-2">Manage Books</a>
<a href="chat.php" class="btn btn-primary">
💬 Chat Messages
</a>
<a href="device_logs.php" class="btn btn-dark">Device Logs</a>
<a href="logout.php" class="btn btn-danger">Logout</a>

</body>
</html>