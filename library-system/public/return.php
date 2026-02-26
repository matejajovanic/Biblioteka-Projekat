<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Book.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: loans.php");
    exit;
}

$db = (new Database())->connect();
$bookModel = new Book($db);

$loan_id = $_POST['loan_id'];
$book_id = $_POST['book_id'];

try {

    $db->beginTransaction();

    // 1️⃣ Update loan
    $stmt = $db->prepare("
        UPDATE loans 
        SET status = 'returned',
            return_date = NOW()
        WHERE id = ? AND user_id = ?
    ");

    $stmt->execute([$loan_id, $_SESSION['user']['id']]);

    // 2️⃣ Increase available copies
    $bookModel->increaseAvailable($book_id);

    $db->commit();

} catch(Exception $e){
    $db->rollBack();
    die("Error: " . $e->getMessage());
}

header("Location: loans.php");
exit;