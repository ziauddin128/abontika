<?php
require "../config.php";
require "function.php";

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

$sql = "INSERT INTO `products` (`category`, `title`, `slug`, `price`, `discount_price`, `colors`, `sizes`, `description`, `thumbnail`, `media_files`, `created_at`) VALUES (?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);


$stmt->bind_param(
    "issddssssss",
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
    $created_at
);

if ($stmt->execute()) {
    $response = [
        "success" => true,
        "message" => "Product added successfully",
    ];
} else {
    $response = [
        "success" => false,
        "message" => "Data added failed!",
    ];
}

echo json_encode($response);
