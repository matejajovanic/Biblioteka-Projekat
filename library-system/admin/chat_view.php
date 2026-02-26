<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['thread'])){
    die("Thread not found.");
}

$threadId = (int)$_GET['thread'];
$db = (new Database())->connect();

/* PROVERI DA THREAD POSTOJI */
$stmt = $db->prepare("SELECT * FROM chat_threads WHERE id=?");
$stmt->execute([$threadId]);
$thread = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$thread){
    die("Thread not found.");
}

/* SLANJE PORUKE */
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $message = trim($_POST['message']);

    if($message){
        $stmt = $db->prepare("
            INSERT INTO chat_messages (thread_id, sender_id, message, created_at)
            VALUES (?, ?, ?, NOW())
        ");

        // Admin ID (uzima se iz session admin)
        $stmt->execute([$threadId, $_SESSION['admin']['id'], $message]);
    }

    header("Location: chat_view.php?thread=".$threadId);
    exit;
}

$stmt = $db->prepare("
    SELECT chat_messages.*, users.first_name, users.role
    FROM chat_messages
    JOIN users ON chat_messages.id = users.id
    WHERE chat_messages.thread_id=?
    ORDER BY chat_messages.created_at ASC
");
$stmt->execute([$threadId]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Chat View</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>💬 Conversation</h3>
<a href="chat.php" class="btn btn-secondary mb-3">Back</a>

<div class="card p-3 mb-3" style="height:400px; overflow-y:auto;">
<?php foreach($messages as $msg): ?>
<div class="mb-2">
<strong>
<?= $msg['role'] === 'admin' ? 'Admin' : 'User' ?>:
</strong>
<?= htmlspecialchars($msg['message']) ?>
<br>
<small class="text-muted"><?= $msg['created_at'] ?></small>
</div>
<hr>
<?php endforeach; ?>
</div>

<form method="POST">
<div class="input-group">
<input type="text" name="message" class="form-control" required>
<button class="btn btn-primary">Send</button>
</div>
</form>

</body>
</html>