<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Book.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['book_id'])){
    header("Location: books.php");
    exit;
}

$db = (new Database())->connect();
$bookModel = new Book($db);

$book_id = $_POST['book_id'];
$user_id = $_SESSION['user']['id'];

// Provera da li ima dostupnih primeraka
$book = $bookModel->getById($book_id);

if(!$book || $book['available_copies'] <= 0){
    header("Location: books.php");
    exit;
}

try {

    $db->beginTransaction();

    // 1️⃣ Ubaci u loans
    $stmt = $db->prepare("
        INSERT INTO loans 
        (user_id, book_id, issued_by, loan_date, due_date, status, penalty_amount, created_at)
        VALUES (?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY), 'active', 0, NOW())
    ");

    $stmt->execute([
        $user_id,
        $book_id,
        1 // issued_by (admin ID)
    ]);

    // 2️⃣ Smanji available_copies
    $bookModel->decreaseAvailable($book_id);

    $db->commit();

} catch(Exception $e){
    $db->rollBack();
    die("Error: " . $e->getMessage());
}

header("Location: loans.php");
exit;