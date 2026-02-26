<?php
require_once __DIR__ . "/../config/database.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$db = (new Database())->connect();

if (isset($_GET['id'])) {
    $userId = $_GET['id'];
    
    try {
        $stmt = $db->prepare("SELECT id, first_name, last_name, email, role, is_active FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            echo json_encode(["status" => 200, "data" => $user]);
        } else {
            echo json_encode(["status" => 404, "message" => "Korisnik nije pronađen."]);
        }
    } catch (Exception $e) {
        echo json_encode(["status" => 500, "message" => $e->getMessage()]);
    }
}