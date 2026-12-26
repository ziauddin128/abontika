<?php
function redirect($url)
{
    echo "<script>window.location.assign('$url')</script>";
    exit();
}

function uploadFile($file, $folder = "storage")
{
    if (!isset($file) || $file['error'] != 0) {
        return null;
    }

    $filename = time() . "_" . basename($file['name']);
    $target = "../$folder/" . $filename;

    if (move_uploaded_file($file['tmp_name'], $target)) {
        return $filename;
    }

    return null;
}

function generateSlug($string)
{
    // Convert to lowercase
    $slug = strtolower($string);

    // Replace spaces and special characters with hyphens
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

    // Remove leading and trailing hyphens
    $slug = trim($slug, '-');

    return $slug;
}

 