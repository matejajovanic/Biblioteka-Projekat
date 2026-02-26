<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Chat.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$db = (new Database())->connect();
$chat = new Chat($db);

$user_id = $_SESSION['user']['id'];
$thread_id = $chat->getOrCreateThread($user_id);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $message = trim($_POST['message']);
    if($message){
        $chat->sendMessage($thread_id, 'user', $message);
    }
}

$messages = $chat->getMessages($thread_id);
?>

<!DOCTYPE html>
<html>
<head>
<title>Chat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<h3>💬 Support Chat</h3>

<div class="border p-3 mb-3" style="height:400px; overflow-y:auto; background:#f8f9fa;">

<?php foreach($messages as $msg): ?>

<div class="mb-2">
<strong><?= $msg['sender_role'] == 'user' ? 'You' : 'Admin' ?>:</strong>
<?= htmlspecialchars($msg['message']) ?>
<br>
<small class="text-muted"><?= $msg['created_at'] ?></small>
</div>

<?php endforeach; ?>

</div>

<form method="POST">
<textarea name="message" class="form-control mb-2" required></textarea>
<button class="btn btn-primary">Send</button>
</form>

</body>
</html>