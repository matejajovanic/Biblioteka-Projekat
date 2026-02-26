<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

if(isset($_POST['login'])){
    $db = (new Database())->connect();

    $stmt = $db->prepare("SELECT * FROM users WHERE email=? AND role='admin'");
    $stmt->execute([$_POST['email']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if($admin && password_verify($_POST['password'], $admin['password'])){
        $_SESSION['admin'] = $admin;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>🔐 Admin Login</h3>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<button name="login" class="btn btn-dark w-100">Login</button>
</form>

</body>
</html>