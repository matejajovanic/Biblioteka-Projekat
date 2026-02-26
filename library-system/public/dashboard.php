<?php
require_once __DIR__ . "/../config/config.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Welcome, <?= $_SESSION['user']['first_name'] ?></h3>

<div class="d-grid gap-3 col-6">

<a href="books.php" class="btn btn-primary">📚 Browse Books</a>

<a href="loans.php" class="btn btn-success">📖 My Loans</a>

<a href="chat.php" class="btn btn-warning">💬 Live Chat</a>

<a href="card.php" class="btn btn-info">My Card</a>

<a href="logout.php" class="btn btn-danger">🚪 Logout</a>

</div>

</body>
</html>