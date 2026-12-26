<?php
header('Content-Type: application/json');

// Database Connection
require "../admin/config.php";

// Receive GET Data
$category_id = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$sort = $_GET['sort'] ?? 'latest';

// Pagination Settings
$limit = 15;
$offset = ($page - 1) * $limit;

// Sorting
$orderBy = "id DESC";

switch ($sort) {
    case 'oldest':
        $orderBy = "id ASC";
        break;

    case 'high-low':
        $orderBy = "(CASE WHEN discount_price > 0 THEN discount_price ELSE price END) DESC";
        break;

    case 'low-high':
        $orderBy = "(CASE WHEN discount_price > 0 THEN discount_price ELSE price END) ASC";
        break;

    default:
        $orderBy = "id DESC";
        break;
}

// Count Total Products
if ($category_id > 0) {

    $count_sql = "SELECT COUNT(*) AS total FROM products WHERE category = ?";
    $count_stmt = mysqli_prepare($conn, $count_sql);
    mysqli_stmt_bind_param($count_stmt, "i", $category_id);
} else {

    $count_sql = "SELECT COUNT(*) AS total FROM products";
    $count_stmt = mysqli_prepare($conn, $count_sql);
}

mysqli_stmt_execute($count_stmt);
$count_result = mysqli_stmt_get_result($count_stmt);
$count_row = mysqli_fetch_assoc($count_result);

$total_products = (int) $count_row['total'];

$total_pages = (int) ceil($total_products / $limit);

// No Products
if ($total_products === 0 || $page > $total_pages) {

    echo json_encode([
        'status' => 'error',
        'message' => 'No products found!'
    ]);

    exit;
}

// Get Products
if ($category_id > 0) {

    $sql = "SELECT * FROM products
            WHERE category = ?
            ORDER BY $orderBy
            LIMIT ? OFFSET ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iii", $category_id, $limit, $offset);
} else {

    $sql = "SELECT * FROM products
            ORDER BY $orderBy
            LIMIT ? OFFSET ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Generate Product HTML
$html = '';

while ($row = mysqli_fetch_assoc($result)) {

    $thumbnail = htmlspecialchars($row['thumbnail']);
    $title = htmlspecialchars($row['title']);
    $slug = htmlspecialchars($row['slug']);

    $html .= '
    <div class="col-6 col-md-4 col-lg-3">
        <div class="product-item">

            <div class="product-img">
                <div class="product-img-main">
                    <img src="admin/storage/' . $thumbnail . '" alt="' . $title . '">
                </div>

                <div class="product-img-hidden d-none">
                    <img src="admin/storage/' . $thumbnail . '" alt="' . $title . '">
                </div>
            </div>

            <div class="product-det">

                <h1>' . $title . '</h1>

                <h2>';

    if ($row['discount_price'] > 0) {

        $html .= '
            <span class="product-discount" style="text-decoration: line-through;">
                ৳ ' . htmlspecialchars($row['price']) . '
            </span>

            <span class="product-price">
                ৳ ' . htmlspecialchars($row['discount_price']) . '
            </span>';
    } else {

        $html .= '
            <span class="product-price">
                ৳ ' . htmlspecialchars($row['price']) . '
            </span>';
    }

    $html .= '
                </h2>

                <div class="banner-action-btns">
                    <a href="javascript:void(0)" data-id="' . $row['id'] . '" class="cmn-btns active whatsapp-order">Order Now</a>

                    <a href="product?slug=' . $slug . '" class="cmn-btns inactive">
                        More Details
                    </a>
                </div>

            </div>
        </div>
    </div>';
}

// Pagination HTML
$pagination = '';

$pagination .= '
<li class="page-item ' . ($page <= 1 ? 'disabled' : '') . '">
    <a href="#" class="page-link ajax-page" data-page="' . ($page - 1) . '">
        Previous
    </a>
</li>';

for ($i = 1; $i <= $total_pages; $i++) {

    $active = ($i == $page) ? 'active' : '';

    $pagination .= '
    <li class="page-item ' . $active . '">
        <a href="#" class="page-link ajax-page" data-page="' . $i . '">
            ' . $i . '
        </a>
    </li>';
}

$pagination .= '
<li class="page-item ' . ($page >= $total_pages ? 'disabled' : '') . '">
    <a href="#" class="page-link ajax-page" data-page="' . ($page + 1) . '">
        Next
    </a>
</li>';

// Showing Count
$start = $offset + 1;
$end = min($offset + $limit, $total_products);

$count_text = "Showing {$start}–{$end} of {$total_products} results";

// JSON Response
echo json_encode([
    'status' => 'success',
    'html' => $html,
    'pagination' => $pagination,
    'count_text' => $count_text,
    'total_products' => $total_products,
    'total_pages' => $total_pages,
    'current_page' => $page
]);
