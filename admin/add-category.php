<?php
require "shared/top.php";
?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Add Category</h1>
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
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" required class="form-control" placeholder="Enter Title">
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*" class="form-control h-100" required style="cursor: pointer">
                  </div>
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
  // Add Form
  $("#data-form").submit(function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    $.ajax({
      url: "api/add-category.php",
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