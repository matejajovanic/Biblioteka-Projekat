<?php

class User {

    private $conn;
    private $table = "users";

    public function __construct($db){
        $this->conn = $db;
    }

    public function login($email, $password){

        $sql = "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){
            return $user;
        }

        return false;
    }
}