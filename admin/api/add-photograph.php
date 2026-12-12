<?php
require "../config.php";
require "function.php";


$year = $_POST['year'];
$date = $_POST['date'];
$location = $_POST['location'];
$coordinate = isset($_POST['coordinate']) ? $_POST['coordinate'] : "";
$description = isset($_POST['description']) ? $_POST['description'] : "";

// Check year & If unique do Insert
$checkYear = $conn->prepare("SELECT id FROM `years` WHERE year = ?");
$checkYear->bind_param("s", $year);
$checkYear->execute();
$checkYear->store_result();

if ($checkYear->num_rows == 0) {
    $insertYear = $conn->prepare("INSERT INTO `years` (`year`) VALUES (?)");
    $insertYear->bind_param("s", $year);
    $insertYear->execute();
    $insertYear->close();
}

$checkYear->close();


// Check location & If unique do Insert
$checkLocation = $conn->prepare("SELECT id FROM `locations` WHERE location = ?");
$checkLocation->bind_param("s", $location);
$checkLocation->execute();
$checkLocation->store_result();

if ($checkLocation->num_rows == 0) {
    $insertLocation = $conn->prepare("INSERT INTO `locations` (`location`) VALUES (?)");
    $insertLocation->bind_param("s", $location);
    $insertLocation->execute();
    $insertLocation->close();
}

$checkLocation->close();



// Thumbnail Upload
$thumbnail = uploadFile($_FILES['thumbnail']);

// media multiple upload
$mediaFiles = [];
if (isset($_FILES['media']) && !empty($_FILES['media']['name'][0])) {
    foreach ($_FILES['media']['name'] as $key => $val) {

        if ($_FILES['media']['error'][$key] == 0) {
            $file = [
                'name' => $_FILES['media']['name'][$key],
                'tmp_name' => $_FILES['media']['tmp_name'][$key],
                'error' => $_FILES['media']['error'][$key]
            ];

            $uploaded = uploadFile($file);

            if ($uploaded) {
                $mediaFiles[] = $uploaded;
            }
        }
    }
}
$media_json = json_encode($mediaFiles);

$created_at = date('Y-m-d H:i:s');

$sql = "INSERT INTO `photographs` (`year`, `date`, `location`, `coordinate`, `description`, `thumbnail`, `media_files`, `created_at`) VALUES (?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);


$stmt->bind_param(
    "ssssssss",
    $year,
    $date,
    $location,
    $coordinate,
    $description,
    $thumbnail,
    $media_json,
    $created_at
);

if ($stmt->execute()) {
    $response = [
        "success" => true,
        "message" => "Photographs added successfully",
    ];
} else {
    $response = [
        "success" => false,
        "message" => "Data added failed!",
    ];
}

echo json_encode($response);
