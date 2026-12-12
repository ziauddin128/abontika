<?php
require "../config.php";
require "function.php";

$id = $_POST['id'] ?? '';

if ($id == "") {
    echo json_encode(["success" => false, "message" => "Invalid ID"]);
    exit;
}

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

// Thumbnail
$thumbnail = $_POST['old-thumbnail'] ?? "";
if (!empty($_FILES['thumbnail']['name'])) {
    $thumbnail = uploadFile($_FILES['thumbnail']);
}

// =====================
// MEDIA (OLD + NEW MERGE)
// =====================
$final_media = [];

// keep old
if (!empty($_POST['old_media'])) {
    foreach ($_POST['old_media'] as $file) {
        $final_media[] = $file;
    }
}

// add new
if (isset($_FILES['new_media']) && !empty($_FILES['new_media']['name'][0])) {
    foreach ($_FILES['new_media']['name'] as $key => $val) {

        if ($_FILES['new_media']['error'][$key] == 0) {
            $file = [
                'name' => $_FILES['new_media']['name'][$key],
                'tmp_name' => $_FILES['new_media']['tmp_name'][$key],
                'error' => $_FILES['new_media']['error'][$key]
            ];

            $uploaded = uploadFile($file);

            if ($uploaded) {
                $final_media[] = $uploaded;
            }
        }
    }
}

$media_json = json_encode($final_media);

// =====================
// UPDATE QUERY
// =====================
$sql = "UPDATE `photographs` SET
    `year`=?, `date`=?,
    `location`=?, `coordinate`=?,
    `description`=?, `thumbnail`=?,
    `media_files`=?
WHERE id=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssssi",
    $year,
    $date,
    $location,
    $coordinate,
    $description,
    $thumbnail,
    $media_json,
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
