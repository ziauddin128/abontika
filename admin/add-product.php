<?php
require "shared/top.php";

// Fetch Category
$fetch_category_sql = "SELECT * FROM `categories` ORDER BY `id` ASC";
$fetch_category_res = mysqli_query($conn, $fetch_category_sql);


?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Add Product</h1>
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
                          <option value="<?= $fetch_category_row['id'] ?>"><?= $fetch_category_row['title'] ?></option>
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
                    <input type="text" name="title" required class="form-control" placeholder="Enter Title">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" required class="form-control" placeholder="Enter Price">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Discount Price</label>
                    <input type="number" name="discount_price" class="form-control" placeholder="Enter Discount Price">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Colors</label>
                    <input type="text" name="colors" class="form-control" placeholder="Example: Red, Blue, Green">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>Size</label>
                    <input type="text" name="sizes" class="form-control" placeholder="Example: S, M, L, 34, 36">
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required placeholder="Write Description" rows="5"></textarea>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*" class="form-control h-100" required style="cursor: pointer">
                  </div>
                </div>

                <div class="col-md-12">
                  <h3 class="text-primary my-3">Product Images</h3>
                  <div class="row">
                    <div class="col-md-10">
                      <div class="form-group">
                        <label>Image</label>
                        <input type="file" accept="image/*" class="form-control h-100" required name="media[]">
                      </div>
                    </div>
                  </div>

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
              <button type="submit" class="btn btn-primary">Submit</button>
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
            <input type="file" accept="image/*"  required class="form-control h-100" name="media[]">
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

  // Add Form
  $("#data-form").submit(function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    $.ajax({
      url: "api/add-product.php",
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
          });

          $("#data-form").trigger("reset");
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