<?php
require "../config.php";
require "function.php";

$id = $_POST['id'] ?? '';

if ($id == "") {
    echo json_encode(["success" => false, "message" => "Invalid ID"]);
    exit;
}

$title = $_POST['title'];
 
// Thumbnail
$thumbnail = $_POST['old-thumbnail'] ?? "";
if (!empty($_FILES['thumbnail']['name'])) {
    $thumbnail = uploadFile($_FILES['thumbnail']);
}

    
// =====================
// UPDATE QUERY
// =====================
$sql = "UPDATE `categories` SET `title`=?, `thumbnail`=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssi",
    $title,
    $thumbnail,
    $id
);
if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Data updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No changes has been made!"
    ]);
}
