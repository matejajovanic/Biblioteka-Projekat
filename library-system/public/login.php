<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../includes/MobileDetect.php"; // <-- BITNO IME

$db = (new Database())->connect();
$userModel = new User($db);

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = $userModel->login($email, $password);

    if($user){

        $_SESSION['user'] = $user;

        /* ===============================
           MOBILE DETECT + IP LOGGING
        =============================== */

        $detect = new Mobile_Detect(); 

        // Device type
        if($detect->isTablet()){
            $deviceType = 'Tablet';
        } elseif($detect->isMobile()){
            $deviceType = 'Mobile';
        } else {
            $deviceType = 'Desktop';
        }

        // User agent
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

        // OS
        $os = php_uname('s');

        // IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

        // Default values
        $country = 'Unknown';
        $city = 'Unknown';
        $isp = 'Unknown';

        // IP API
        $ipApiResponse = @file_get_contents("http://ip-api.com/json/" . $ip);

        if($ipApiResponse){
            $ipData = json_decode($ipApiResponse);

            if($ipData && $ipData->status === 'success'){
                $country = $ipData->country ?? 'Unknown';
                $city = $ipData->city ?? 'Unknown';
                $isp = $ipData->isp ?? 'Unknown';
            }
        }

        // INSERT
        $stmt = $db->prepare("
            INSERT INTO device_logs 
            (user_id, ip_address, country, city, isp, device_type, os, browser, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $user['id'],
            $ip,
            $country,
            $city,
            $isp,
            $deviceType,
            $os,
            $userAgent,
            $userAgent
        ]);

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid credentials";
    }
}
?>