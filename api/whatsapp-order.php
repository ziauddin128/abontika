<?php

header('Content-Type: application/json');
require "../admin/config.php"; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request!'
    ]);
    exit;
}

$product_id = (int) ($_POST['product_id'] ?? 0);

if ($product_id <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid product!'
    ]);
    exit;
}

$color = trim($_POST['color'] ?? '');
$size = trim($_POST['size'] ?? '');

// Get Product
$sql = "SELECT id, title, price, discount_price FROM products WHERE id = ? LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Product not found!'
    ]);
    exit;
}

$product = mysqli_fetch_assoc($result);

// Final Price
$final_price = ($product['discount_price'] > 0)
    ? $product['discount_price']
    : $product['price'];

// WhatsApp Number
$whatsapp_sql = "SELECT whatsapp_number FROM whatsapp_account LIMIT 1";
$whatsapp_result = mysqli_query($conn, $whatsapp_sql);
$whatsapp_row = mysqli_fetch_assoc($whatsapp_result);

$whatsapp_number = "88".$whatsapp_row['whatsapp_number'];

// Message
$message = "Assalamu Alaikum!\n\n";
$message .= "I want to order this product.\n\n";
$message .= "Product: " . $product['title'] . "\n";
if ($color !== '') {
    $message .= "Color: " . $color . "\n";
}
if ($size !== '') {
    $message .= "Size: " . $size . "\n";
}
$message .= "Price: Tk. " . $final_price . "\n\n";


$message .= "Please provide more details.";

// WhatsApp URL
$whatsapp_url = "https://wa.me/" . $whatsapp_number . "?text=" . urlencode($message);

echo json_encode([
    'status' => 'success',
    'whatsapp_url' => $whatsapp_url
]);

?>