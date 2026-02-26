<?php
session_start();

// Brišemo samo admin sesiju
unset($_SESSION['admin']);

// Opcionalno: ako želiš da se kompletno uništi sesija
// session_destroy();

header("Location: login.php");
exit;