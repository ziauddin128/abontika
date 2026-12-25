<?php
require "shared/top.php";

if (!isset($_GET['id']) || $_GET['id'] == "") {
  redirect('products');
}

$id = $_GET['id'];

// get product details
$sql = "SELECT * FROM `products` WHERE `id` = ?";
$res = $conn->prepare($sql);
$res->bind_Param('i', $id);
$res->execute();
$result = $res->get_result();
if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
} else {
  redirect('products');
}

// Fetch Category
$fetch_category_sql = "SELECT * FROM `categories` ORDER BY `id` ASC";
$fetch_category_res = mysqli_query($conn, $fetch_category_sql);


?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Edit Product</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="row">

      <div class="col-md-12">
        <div class="card card-primary">
          <form id="data-form" method="post">

            <input type="hidden" name="id" value="<?= $row['id'] ?>">

            <div class="card-body">
              <div class="row">

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Category</label>
                    <?php
                    if (mysqli_num_rows($fetch_category_res) > 0) {
                    ?>
                      <select class="form-control" name="category" id="select-category" required style="cursor: pointer;">
                        <option value="">Select category</option>
                        <?php
                        while ($fetch_category_row = mysqli_fetch_assoc($fetch_category_res)) {
                        ?>
                          <option <?php echo ($fetch_category_row['id'] == $row['category']) ? 'selected' : ''; ?> value="<?= $fetch_category_row['id'] ?>"><?= $fetch_category_row['title'] ?></option>
                        <?php
                        }
                        ?>
                      </select>
                    <?php
                    } else {
                    ?>
                      <br>
                      please add a category first. <a href="add-category">Click here</a> to add category.
                    <?php
                    }
                    ?>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?= $row['title'] ?>" class="form-control" placeholder="Enter Title" required>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" required class="form-control" value="<?= $row['price'] ?>" placeholder="Enter Price">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Discount Price</label>
                    <input type="number" name="discount_price" value="<?= $row['discount_price'] ?>" class="form-control" placeholder="Enter Discount Price">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Colors</label>
                    <input type="text" name="colors" value="<?= htmlspecialchars(implode(', ', json_decode($row['colors'] ?? '[]', true) ?: [])) ?>" class="form-control" placeholder="Example: Red, Blue, Green">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Size</label>
                    <input type="text" name="sizes" value="<?= htmlspecialchars(implode(', ', json_decode($row['sizes'] ?? '[]', true) ?: [])) ?>" class="form-control" placeholder="Example: S, M, L, 34, 36">
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" required class="form-control" placeholder="Write Description" rows="5"><?= $row['description'] ?></textarea>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*" class="form-control h-100" style="cursor: pointer">

                    <br>
                    <input type="hidden" name="old-thumbnail" value="<?= $row['thumbnail'] ?>" class="form-control">
                    <img src="storage/<?= $row['thumbnail'] ?>" class="admin-thumbnail-img img-thumbnail" alt="">
                  </div>
                </div>

                <div class="col-md-12">
                  <h3 class="text-primary my-3">Product Images</h3>

                  <?php
                  if (!empty($row['media_files'])) {
                    $media_files = json_decode($row['media_files'], true);

                    foreach ($media_files as $media) {
                  ?>
                      <div class="row media-file-wrapper mb-3">
                        <div class="col-md-8 col-lg-10">
                          <div class="form-group">
                            <input type="hidden" class="form-control" value="<?= $media ?>" name="old_media[]">
                            <img src="storage/<?= $media ?>" class="admin-thumbnail-img img-thumbnail" alt="">
                          </div>
                        </div>

                        <div class="col-md-4 col-lg-2">
                          <button type="button" class="btn btn-danger" onclick="removeMediaRow(this)">
                            <i class="fa-solid fa-minus"></i> Remove
                          </button>
                        </div>
                      </div>
                    <?php
                    }
                    ?>

                  <?php
                  } else {
                  ?>
                    <div class="row media-file-wrapper">
                      <div class="col-md-8 col-lg-10">
                        <div class="form-group">
                          <label>Image</label>
                          <input type="file" class="form-control h-100" required name="new_media[]">
                        </div>
                      </div>
                    </div>
                  <?php
                  }
                  ?>

                  <div class="media_file_wrapper_new"></div>

                  <div class="mt-1">
                    <button type="button" class="btn btn-secondary" onclick="addMediaRow()">
                      <i class="fa-solid fa-plus"></i>
                      Add More
                    </button>
                  </div>
                </div>

              </div>

            </div>
            <div class="card-footer">
              <button type="submit" class="btn btn-primary">Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>


<?php
require "shared/footer.php";
?>

<script>
  // Media file dynamically add
  function addMediaRow() {
    const wrapper = document.querySelector('.media_file_wrapper_new');

    const newRow = document.createElement('div');
    newRow.className = 'row align-items-center media-file-wrapper';
    newRow.innerHTML = `
    <div class="col-md-8 col-lg-10">
        <div class="form-group">
        <label>Image</label>
            <input type="file" accept="image/*"  required class="form-control h-100" name="new_media[]">
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <button type="button" class="btn btn-danger" onclick="removeMediaRow(this)">
          <i class="fa-solid fa-minus"></i> Remove
        </button>
    </div>
    `;
    wrapper.appendChild(newRow);
  }

  // Media file remove
  function removeMediaRow(btn) {
    const wrapper = btn.closest('.media-file-wrapper').parentElement;
    btn.closest('.media-file-wrapper').remove();
  }


  // Update Form
  $("#data-form").submit(function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    $.ajax({
      url: "api/edit-product.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      beforeSend: function() {
        Swal.fire({
          title: "Uploading...",
          text: "Please wait",
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });
      },
      success: function(result) {
        let data = JSON.parse(result);
        if (data.success) {
          Swal.fire({
            title: "Success",
            text: data.message,
            icon: "success"
          }).then(() => {
            window.location.reload();
          });
        } else {
          Swal.fire({
            title: "Failed",
            text: data.message,
            icon: "error"
          });
        }
      }
    })
  })
</script>