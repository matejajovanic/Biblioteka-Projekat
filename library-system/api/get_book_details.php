<?php
error_reporting(0);
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Povezivanje na bazu - proveri da li je db.php ili database.php
include_once 'db.php'; 

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Osiguravamo da je ID broj

    // Provera konekcije (ako ti se u db.php konekcija zove drugačije, promeni $conn)
    if (!isset($conn) || $conn->connect_error) {
        echo json_encode(["status" => 500, "message" => "Problem sa konekcijom na bazu"]);
        exit;
    }

    $query = "SELECT id, title, author, available_copies, description FROM books WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();
        echo json_encode([
            "status" => 200,
            "data" => $book
        ]);
    } else {
        echo json_encode(["status" => 404, "message" => "Knjiga nije pronađena u bazi"]);
    }
} else {
    echo json_encode(["status" => 400, "message" => "Nije prosleđen ID"]);
}
?>