<?php

require "../config.php";

$id = $_POST['id'];

$stmt = $conn->prepare("SELECT thumbnail, media_files FROM photographs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    // Thumbnail delete
    if (!empty($row['thumbnail'])) {
        $thumb = "../storage/" . $row['thumbnail'];
        if (file_exists($thumb)) {
            unlink($thumb);
        }
    }

    // Multiple media delete
    $media = json_decode($row['media_files'], true);

    if (is_array($media)) {
        foreach ($media as $file) {
            $path = "../storage/" . $file;
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }

    // delete row from delete
    $delete = $conn->prepare("DELETE FROM photographs WHERE id = ?");
    $delete->bind_param("i", $id);

    if ($delete->execute()) {
        $response = [
            "success" => true,
            "message" => "Data deleted successfully!"
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Delete failed!"
        ];
    }

} else {

    $response = [
        "success" => false,
        "message" => "Record not found!"
    ];

}

echo json_encode($response);