<?php
require "../config.php";
require "function.php";

$title = $_POST['title'];
$thumbnail = uploadFile($_FILES['thumbnail']);

$sql = "INSERT INTO `categories` (`title`, `thumbnail`) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ss",
    $title,
    $thumbnail
);

if ($stmt->execute()) {
    $response = [
        "success" => true,
        "message" => "Category added successfully",
    ];
} else {
    $response = [
        "success" => false,
        "message" => "Data added failed!",
    ];
}

echo json_encode($response);
