<?php
require_once __DIR__ . "/../config/database.php";

header("Content-Type: application/json");

$db = (new Database())->connect();
$method = $_SERVER['REQUEST_METHOD'];

switch($method){

    /* =========================
       GET - MESSAGES
    ========================= */
    case 'GET':

        if(!isset($_GET['user_id'])){
            http_response_code(400);
            echo json_encode(["status"=>400,"message"=>"user_id required"]);
            exit;
        }

        $user_id = $_GET['user_id'];

        // Traži thread
        $stmt = $db->prepare("SELECT id FROM chat_threads WHERE user_id=?");
        $stmt->execute([$user_id]);
        $thread = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$thread){
            http_response_code(200);
            echo json_encode([
                "status"=>200,
                "message"=>"No messages",
                "data"=>[]
            ]);
            exit;
        }

        $stmt = $db->prepare("
            SELECT sender_role, message, created_at
            FROM chat_messages
            WHERE thread_id=?
            ORDER BY created_at ASC
        ");
        $stmt->execute([$thread['id']]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        echo json_encode([
            "status"=>200,
            "message"=>"Messages fetched",
            "data"=>$messages
        ]);
    break;



    /* =========================
       POST - SEND MESSAGE
    ========================= */
    case 'POST':

        $input = json_decode(file_get_contents("php://input"), true);

        if(!isset($input['user_id'], $input['message'])){
            http_response_code(400);
            echo json_encode(["status"=>400,"message"=>"Missing fields"]);
            exit;
        }

        $user_id = $input['user_id'];
        $message = trim($input['message']);

        // 🔥 OVDE JE KLJUČNO
        $sender_role = isset($input['sender_role']) ? $input['sender_role'] : 'user';

        if($message === ""){
            http_response_code(400);
            echo json_encode(["status"=>400,"message"=>"Empty message"]);
            exit;
        }

        // Proveri thread
        $stmt = $db->prepare("SELECT id FROM chat_threads WHERE user_id=?");
        $stmt->execute([$user_id]);
        $thread = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$thread){
            // kreiraj novi thread
            $db->prepare("INSERT INTO chat_threads (user_id, created_at) VALUES (?, NOW())")
               ->execute([$user_id]);

            $thread_id = $db->lastInsertId();
        } else {
            $thread_id = $thread['id'];
        }

        // Ubaci poruku sa ispravnim sender_role
        $db->prepare("
            INSERT INTO chat_messages (thread_id, sender_role, message, created_at)
            VALUES (?, ?, ?, NOW())
        ")->execute([$thread_id, $sender_role, $message]);

        http_response_code(201);
        echo json_encode([
            "status"=>201,
            "message"=>"Message sent"
        ]);
    break;


    default:
        http_response_code(405);
        echo json_encode(["status"=>405,"message"=>"Method not allowed"]);
}