<?php
require_once __DIR__ . "/../config/database.php";

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$db = (new Database())->connect();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') exit; // Handle CORS preflight

switch($method){

    case 'GET':
        if(isset($_GET['user_id'])){
            // Korisnički prikaz: traži se status 'active'
            $stmt = $db->prepare("
                SELECT loans.*, books.title as title
                FROM loans
                JOIN books ON loans.book_id = books.id
                WHERE loans.user_id=? AND loans.status='active'
            ");
            $stmt->execute([$_GET['user_id']]);
        } else {
            // Admin prikaz: JOIN sa users i books
            // Dodao sam 'AS user_email' i 'AS book_title' da se poklopi sa JS kodom
            // Takođe proveravamo da li je status 'returned' (0 ili 1)
            $stmt = $db->query("
                SELECT 
                    loans.*, 
                    users.email AS user_email, 
                    books.title AS book_title,
                    CASE WHEN loans.status = 'returned' THEN 1 ELSE 0 END AS returned
                FROM loans
                JOIN users ON loans.user_id = users.id
                JOIN books ON loans.book_id = books.id
                ORDER BY loans.loan_date DESC
            ");
        }

        $loans = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => 200,
            "message" => "Loans fetched",
            "data" => $loans
        ]);
    break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if(!isset($input['user_id'], $input['book_id'])){
            http_response_code(400);
            echo json_encode(["status"=>400,"message"=>"Missing fields"]);
            exit;
        }

        $db->beginTransaction();
        $check = $db->prepare("SELECT available_copies FROM books WHERE id=? FOR UPDATE");
        $check->execute([$input['book_id']]);
        $book = $check->fetch(PDO::FETCH_ASSOC);

        if(!$book || $book['available_copies'] <= 0){
            $db->rollBack();
            http_response_code(400);
            echo json_encode(["status"=>400,"message"=>"Book not available"]);
            exit;
        }

        $stmt = $db->prepare("
            INSERT INTO loans (user_id, book_id, loan_date, due_date, status)
            VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 'active')
        ");
        $stmt->execute([$input['user_id'], $input['book_id']]);

        $db->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id=?")->execute([$input['book_id']]);
        $db->commit();

        echo json_encode(["status"=>201,"message"=>"Book borrowed successfully"]);
    break;

    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true);
        if(!isset($input['loan_id'])){
            http_response_code(400);
            echo json_encode(["status"=>400,"message"=>"Loan ID required"]);
            exit;
        }

        $db->beginTransaction();
        $stmt = $db->prepare("SELECT book_id FROM loans WHERE id=? AND status='active' FOR UPDATE");
        $stmt->execute([$input['loan_id']]);
        $loan = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$loan){
            $db->rollBack();
            http_response_code(404);
            echo json_encode(["status"=>404,"message"=>"Loan not found"]);
            exit;
        }

        $db->prepare("UPDATE loans SET status='returned', return_date=NOW() WHERE id=?")->execute([$input['loan_id']]);
        $db->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id=?")->execute([$loan['book_id']]);
        $db->commit();

        echo json_encode(["status"=>200, "message"=>"Book returned successfully"]);
    break;
}