<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Map - FTTH Planner</title>
</head>
<body>
    <h2>Halaman Map</h2>
    <p>Hanya untuk melihat peta, tanpa akses edit.</p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>
