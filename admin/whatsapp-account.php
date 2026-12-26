<?php
require "shared/top.php";

//Whatsapp number
$sql = "SELECT * FROM `whatsapp_account`";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);


?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Manage Whatsapp Account</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card card-primary">
          <form id="data-form">

            <div class="card-body">
              <div class="form-group">
                <label for="exampleInputEmail1">Whatsapp Number</label>
                <input type="text" name="whatsapp_number"
                  value="<?= $row['whatsapp_number'] ?>" class="form-control" required placeholder="Enter whatsapp number">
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
    $("#data-form").submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: "api/update-whatsapp-account.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                Swal.fire({
                    title: "updating...",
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



