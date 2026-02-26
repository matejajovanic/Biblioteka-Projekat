<?php
require_once __DIR__ . "/../config/database.php";

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$db = (new Database())->connect();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') exit;

switch($method){

    case 'GET':
        $stmt = $db->query("SELECT id, email, first_name, last_name, role, is_active FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => 200,
            "message" => "All users",
            "data" => $users
        ]);
    break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);

        if(isset($input['action']) && $input['action'] === 'login'){
            $stmt = $db->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
            $stmt->execute([$input['email']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if($user && password_verify($input['password'], $user['password'])){
                if($user['is_active'] == 0){
                    http_response_code(403);
                    echo json_encode(["status"=>403, "message"=>"Vaš nalog je blokiran!"]);
                    exit;
                }

                // --- LOGOVANJE UREĐAJA (USKLAĐENO SA TVOJOM BAZOM) ---
                $ip = $_SERVER['REMOTE_ADDR'];
                // Tvoja baza koristi 'device_type' umesto 'device_info'
                $device_type = $input['device_info'] ?? 'Mobile/App';
                
                // Izvlačimo Browser i OS iz User Agenta ako aplikacija ne šalje
                $userAgent = $_SERVER['HTTP_USER_AGENT'];
                
                try {
                    // Koristimo 'accessed_at' umesto 'created_at' jer tvoja baza tako zahteva
                    $logQuery = "INSERT INTO device_logs 
                                (user_id, device_type, ip_address, os, browser, accessed_at) 
                                VALUES (?, ?, ?, ?, ?, NOW())";
                    
                    $logStmt = $db->prepare($logQuery);
                    
                    // Pokušavamo da izvučemo OS i Browser info
                    $os = (strpos($userAgent, 'Windows') !== false) ? 'Windows' : 'Other';
                    $browser = (strpos($userAgent, 'Chrome') !== false) ? 'Chrome' : 'Other';

                    $logStmt->execute([
                        $user['id'], 
                        $device_type, 
                        $ip, 
                        $os, 
                        $browser
                    ]);
                } catch (Exception $e) {
                    // Ako logovanje ne uspe, ne prekidamo login, ali možemo ispisati grešku u log fajl servera
                }
                // ----------------------------------------------------

                unset($user['password']);
                echo json_encode(["status"=>200, "message"=>"OK", "data"=>$user]);
            } else {
                http_response_code(401);
                echo json_encode(["status"=>401, "message"=>"Pogrešan email ili lozinka."]);
            }
            exit;
        }

        $hashed = password_hash($input['password'], PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (email, password, role, is_active) VALUES (?, ?, 'user', 1)");
        $stmt->execute([$input['email'], $hashed]);
        echo json_encode(["status"=>201, "message"=>"Created"]);
    break;

    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true);
        $userId = $input['user_id'] ?? null;
        $newStatus = isset($input['is_active']) ? (int)$input['is_active'] : null;

        if($userId !== null && $newStatus !== null){
            $stmt = $db->prepare("UPDATE users SET is_active=? WHERE id=?");
            $stmt->execute([$newStatus, $userId]);
            echo json_encode(["status"=>200, "message"=>"Status updated"]);
        } else {
            http_response_code(400);
            echo json_encode(["status"=>400, "message"=>"Greška: podaci nedostaju"]);
        }
    break;
}