<?php
require 'config/database.php'; // koneksi PDO

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); // pastikan integer

    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM items WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    header("Location: index.php");
    exit;
}
?>
