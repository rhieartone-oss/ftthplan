<?php
session_start();
require 'config/database.php'; // file koneksi database

// Ambil data dari form
$name           = $_POST['name'] ?? '';
$description    = $_POST['description'] ?? '';
$latitude       = $_POST['latitude'] ?? '';
$longitude      = $_POST['longitude'] ?? '';
$serial_number  = $_POST['serial_number'] ?? '';
$rx_power       = $_POST['rx_power'] ?? null;
$item_type_id   = $_POST['item_type_id'] ?? null;

// Simpan ke database
$query = "INSERT INTO ftth_items (item_type_id, name, description, latitude, longitude, serial_number, rx_power) 
          VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param("issddss", $item_type_id, $name, $description, $latitude, $longitude, $serial_number, $rx_power);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Item berhasil ditambahkan']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan item']);
}
