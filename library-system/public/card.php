<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

$qrData = "http://localhost/library-system/admin/verify_user.php?id=" . $user['id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>My Virtual Card</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card-box{
    max-width:400px;
    margin:auto;
    border-radius:15px;
}
</style>
</head>
<body class="container mt-5 text-center">

<h3>📇 My Virtual Membership Card</h3>

<div class="card card-box shadow p-4">

<h4><?= htmlspecialchars($user['first_name']) ?> <?= htmlspecialchars($user['last_name']) ?></h4>

<p><?= htmlspecialchars($user['email']) ?></p>
<p><?= htmlspecialchars($user['phone']) ?></p>
<p><strong>Member ID:</strong> <?= $user['id'] ?></p>

<hr>

<img src="https://quickchart.io/qr?size=200&text=<?= urlencode($qrData) ?>">

<p class="mt-3 text-muted">
Scan this QR at the library desk
</p>

</div>

<a href="dashboard.php" class="btn btn-secondary mt-4">Back</a>

</body>
</html>