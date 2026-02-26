<?php
require_once "auth.php";
require_once __DIR__ . "/../config/database.php";

$db = (new Database())->connect();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $stmt = $db->prepare("
        INSERT INTO books 
        (title, author, isbn, total_copies, available_copies, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        $_POST['title'],
        $_POST['author'],
        $_POST['isbn'],
        $_POST['copies'],
        $_POST['copies']
    ]);

    header("Location: books.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>➕ Add Book</h3>

<form method="POST">
<input type="text" name="title" class="form-control mb-2" placeholder="Title" required>
<input type="text" name="author" class="form-control mb-2" placeholder="Author" required>
<input type="text" name="isbn" class="form-control mb-2" placeholder="ISBN">
<input type="number" name="copies" class="form-control mb-2" placeholder="Number of copies" required>
<button class="btn btn-success">Add</button>
</form>

</body>
</html>