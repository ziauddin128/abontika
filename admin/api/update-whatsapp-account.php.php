<?php
require "../config.php";
require "function.php";

$whatsapp_number = $_POST['whatsapp_number'] ?? '';
$stmt = $conn->prepare("UPDATE `whatsapp_account` SET `whatsapp_number` = ?");
$stmt->bind_param("s", $whatsapp_number);

$success = $stmt->execute();

if ($success) {
    echo json_encode([
        "success" => true,
        "message" => "Whatsapp account updated successfully",
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No change has been made!"
    ]);
}
