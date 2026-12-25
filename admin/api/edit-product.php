<?php
require "../config.php";
require "function.php";

$id = $_POST['id'] ?? '';

if ($id == "") {
    echo json_encode(["success" => false, "message" => "Invalid ID"]);
    exit;
}

$category = $_POST['category'];
$title = $_POST['title'];
$slug = generateSlug($title);
$price = $_POST['price'];
$discount_price = isset($_POST['discount_price']) ? $_POST['discount_price'] : "";

$colors = isset($_POST['colors']) ? $_POST['colors'] : "";
$colorsArray = array_map('trim', explode(',', $colors));
$colorsJson = json_encode($colorsArray);

$sizes = isset($_POST['sizes']) ? $_POST['sizes'] : "";
$sizesArray = array_map('trim', explode(',', $sizes));
$sizesJson = json_encode($sizesArray);

$description = isset($_POST['description']) ? $_POST['description'] : "";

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
$sql = "UPDATE `products` SET
    `category`=?,`title`=?, `slug`=?, `price`=?, `discount_price`=?,
    `colors`=?, `sizes`=?, `description`=?, `thumbnail`=?,
    `media_files`=?
WHERE id=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "issddsssssi",
    $category,
    $title,
    $slug,
    $price,
    $discount_price,
    $colorsJson,
    $sizesJson,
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
