<?php
require_once __DIR__ . "/../config/database.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$db = (new Database())->connect();

try {
    // Koristimo accessed_at za sortiranje kao u tvom fajlu
    $query = "SELECT dl.*, u.email as user_email 
              FROM device_logs dl 
              LEFT JOIN users u ON dl.user_id = u.id 
              ORDER BY dl.accessed_at DESC";
    
    $stmt = $db->query($query);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => 200,
        "data" => $logs
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => 500, "message" => $e->getMessage()]);
}