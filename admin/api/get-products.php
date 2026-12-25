<?php
require "../config.php";

$sql = "SELECT * FROM `products` ORDER BY `id` DESC";
$res = mysqli_query($conn, $sql);


$html = "";

if (mysqli_num_rows($res) > 0) {
  $sl = 1;
  while ($row = mysqli_fetch_assoc($res)) {

    // Fetch Category Name
    $category_sql = "SELECT `id`, `title` FROM `categories` WHERE `id` = " . $row['category'];
    $category_res = mysqli_query($conn, $category_sql);
    $category_row = mysqli_fetch_assoc($category_res);

    $html .= '<tr id="data-row-' . $row['id'] . '">
                <td>' . $sl . '</td>
                <td>' . $category_row['title'] . '</td>
                <td>' . $row['title'] . '</td>
                <td>
                  <img src="storage/' . $row['thumbnail'] . '" style="width: 80px; height: 80px; border-radius: 0px; object-fit: contain"/>
                </td>
                <td>'
      .
      ($row['discount_price'] > 0 ?
        '<b style="text-decoration: line-through; color: red;">' . $row['price'] . '</b> <b style="color: green;">' . $row['discount_price'] . '</b>'
        :
        '<b style="color: green;">' . $row['price'] . '</b>')
      .
      '</td>
                <td>
                  <div class="d-flex" style="gap: 5px">
                    <a href="edit-product?id=' . $row['id'] . '" class="btn btn-warning py-2">Edit</a>
                    <button class="btn btn-danger py-2" id="delete-btn" data-id="' . $row['id'] . '">Delete</button>
                  </div>
                </td>
              </tr>';
    $sl++;
  }
} else {
  $html .= '<tr>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
                <td>-</td>
              </tr>';
}
echo $html;
