<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Book.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $db = (new Database())->connect();
    $bookModel = new Book($db);

    $user_id = $_POST['user_id'];
    $book_id = $_POST['book_id'];

    $db->beginTransaction();

    $stmt = $db->prepare("
        INSERT INTO loans (user_id, book_id, issued_by, loan_date, due_date, status, penalty_amount, created_at)
        VALUES (?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY), 'active', 0, NOW())
    ");

    $stmt->execute([$user_id, $book_id, $_SESSION['admin']['id']]);

    $bookModel->decreaseAvailable($book_id);

    $db->commit();

    header("Location: verify_user.php?id=".$user_id);
    exit;
}