<?php

class Book {

    private $conn;
    private $table = "books";

    public function __construct($db){
        $this->conn = $db;
    }

    // Sve knjige (sortirane po naslovu)
    public function getAll(){
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY title ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Samo dostupne knjige
    public function getAvailable(){
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE available_copies > 0 ORDER BY title ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Jedna knjiga po ID
    public function getById($id){
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Smanji dostupne kopije (kad se pozajmi)
    public function decreaseAvailable($id){
        $stmt = $this->conn->prepare("
            UPDATE {$this->table}
            SET available_copies = available_copies - 1
            WHERE id = ? AND available_copies > 0
        ");
        return $stmt->execute([$id]);
    }

    // Povećaj dostupne kopije (kad se vrati)
    public function increaseAvailable($id){
        $stmt = $this->conn->prepare("
            UPDATE {$this->table}
            SET available_copies = available_copies + 1
            WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }
public function reserve($user_id, $book_id){
    $stmt = $this->conn->prepare("
        INSERT INTO reservations (user_id, book_id, status, created_at)
        VALUES (?, ?, 'pending', NOW())
    ");
    return $stmt->execute([$user_id, $book_id]);
}
}