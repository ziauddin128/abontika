<?php
require "shared/top.php";

if (!isset($_GET['id']) || $_GET['id'] == "") {
  redirect('categories');
}

$id = $_GET['id'];

// get details
$sql = "SELECT * FROM `categories` WHERE `id` = ?";
$res = $conn->prepare($sql);
$res->bind_Param('i', $id);
$res->execute();
$result = $res->get_result();
if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
} else {
  redirect('categories');
}
?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Edit Category</h1>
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
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?= $row['title'] ?>" class="form-control" placeholder="Enter Title" required>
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
  // Update Form
  $("#data-form").submit(function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    $.ajax({
      url: "api/edit-category.php",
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