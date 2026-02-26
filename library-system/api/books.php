<?php
require_once __DIR__ . "/../config/database.php";

header("Content-Type: application/json");

$db = (new Database())->connect();
$method = $_SERVER['REQUEST_METHOD'];

switch($method){

    /* =========================
       GET - READ
    ========================= */
    case 'GET':
        if(isset($_GET['id'])){
            $stmt = $db->prepare("SELECT * FROM books WHERE id=?");
            $stmt->execute([$_GET['id']]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);

            if($book){
                http_response_code(200);
                echo json_encode([
                    "status" => 200,
                    "message" => "Book found",
                    "data" => $book
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    "status" => 404,
                    "message" => "Book not found"
                ]);
            }
        } else {
            $stmt = $db->query("SELECT * FROM books");
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);

            http_response_code(200);
            echo json_encode([
                "status" => 200,
                "message" => "All books",
                "data" => $books
            ]);
        }
    break;


    /* =========================
       POST - CREATE
    ========================= */
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);

        if(!isset($input['title'], $input['author'])){
            http_response_code(400);
            echo json_encode([
                "status" => 400,
                "message" => "Missing required fields"
            ]);
            exit;
        }

        $stmt = $db->prepare("
            INSERT INTO books (title, author, total_copies, available_copies)
            VALUES (?, ?, 5, 5)
        ");
        $stmt->execute([$input['title'], $input['author']]);

        http_response_code(201);
        echo json_encode([
            "status" => 201,
            "message" => "Book created"
        ]);
    break;


    /* =========================
       PUT - UPDATE
    ========================= */
    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true);

        if(!isset($input['id'])){
            http_response_code(400);
            echo json_encode(["status"=>400,"message"=>"ID required"]);
            exit;
        }

        $stmt = $db->prepare("
            UPDATE books 
            SET title=?, author=?, total_copies=?, available_copies=? 
            WHERE id=?
        ");
        $stmt->execute([
            $input['title'],
            $input['author'],
            $input['total_copies'],
            $input['available_copies'],
            $input['id']
        ]);

        http_response_code(200);
        echo json_encode([
            "status"=>200,
            "message"=>"Book updated"
        ]);
    break;


    /* =========================
       DELETE
    ========================= */
    case 'DELETE':
        $input = json_decode(file_get_contents("php://input"), true);

        if(!isset($input['id'])){
            http_response_code(400);
            echo json_encode(["status"=>400,"message"=>"ID required"]);
            exit;
        }

        $stmt = $db->prepare("DELETE FROM books WHERE id=?");
        $stmt->execute([$input['id']]);

        http_response_code(200);
        echo json_encode([
            "status"=>200,
            "message"=>"Book deleted"
        ]);
    break;

    default:
        http_response_code(405);
        echo json_encode(["status"=>405,"message"=>"Method not allowed"]);
}