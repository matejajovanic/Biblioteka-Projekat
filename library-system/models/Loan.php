<?php

class Loan {

    private $conn;
    private $table = "loans";

    public function __construct($db){
        $this->conn = $db;
    }

    public function borrow($user_id, $book_id){

        $sql = "INSERT INTO {$this->table} 
                (user_id, book_id, issued_by, loan_date, due_date, status, penalty_amount, created_at)
                VALUES (?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY), 'active', 0, NOW())";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$user_id, $book_id, 1]);
    }

    public function getUserLoans($user_id){

        $sql = "SELECT l.*, b.title
                FROM {$this->table} l
                JOIN books b ON l.book_id = b.id
                WHERE l.user_id = ?
                ORDER BY l.loan_date DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}