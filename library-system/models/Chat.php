<?php

class Chat {

    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    public function getOrCreateThread($user_id){
        $stmt = $this->conn->prepare("SELECT * FROM chat_threads WHERE user_id=?");
        $stmt->execute([$user_id]);
        $thread = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$thread){
            $stmt = $this->conn->prepare("INSERT INTO chat_threads (user_id) VALUES (?)");
            $stmt->execute([$user_id]);
            return $this->conn->lastInsertId();
        }

        return $thread['id'];
    }

    public function getMessages($thread_id){
        $stmt = $this->conn->prepare("SELECT * FROM chat_messages WHERE thread_id=? ORDER BY created_at ASC");
        $stmt->execute([$thread_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function sendMessage($thread_id, $role, $message){
        $stmt = $this->conn->prepare("
            INSERT INTO chat_messages (thread_id, sender_role, message)
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([$thread_id, $role, $message]);
    }

    public function getAllThreads(){
        $stmt = $this->conn->query("
            SELECT chat_threads.*, users.first_name, users.last_name
            FROM chat_threads
            JOIN users ON chat_threads.user_id = users.id
            ORDER BY chat_threads.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}