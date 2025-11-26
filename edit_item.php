<?php
session_start();
require 'config/database.php';

// Ambil data dari form
$id             = $_POST['id'] ?? 0;
$name           = $_POST['name'] ?? '';
$description    = $_POST['description'] ?? '';
$latitude       = $_POST['latitude'] ?? '';
$longitude      = $_POST['longitude'] ?? '';
$serial_number  = $_POST['serial_number'] ?? '';
$rx_power       = $_POST['rx_power'] ?? null;
$item_type_id   = $_POST['item_type_id'] ?? null;

// Update data di database
$query = "UPDATE ftth_items 
          SET item_type_id = ?, name = ?, description = ?, latitude = ?, longitude = ?, serial_number = ?, rx_power = ?
          WHERE id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("issddssi", $item_type_id, $name, $description, $latitude, $longitude, $serial_number, $rx_power, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Item berhasil diperbarui']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui item']);
}
