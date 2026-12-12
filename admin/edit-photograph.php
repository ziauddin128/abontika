<?php
require "shared/top.php";

if (!isset($_GET['id']) || $_GET['id'] == "") {
  redirect('photographs');
}

$id = $_GET['id'];

// get peptides details
$sql = "SELECT * FROM `photographs` WHERE `id` = ?";
$res = $conn->prepare($sql);
$res->bind_Param('i', $id);
$res->execute();
$result = $res->get_result();
if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
} else {
  redirect('photographs');
}


// Fetch Year
$fetch_year_sql = "SELECT * FROM `years` ORDER BY `id` DESC";
$fetch_year_res = mysqli_query($conn, $fetch_year_sql);


// Fetch Location
$fetch_location_sql = "SELECT * FROM `locations` ORDER BY `id` DESC";
$fetch_location_res = mysqli_query($conn, $fetch_location_sql);


?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Edit Photograph</h1>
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
                    <label>Year</label>
                    <?php
                    if (mysqli_num_rows($fetch_year_res) > 0) {
                    ?>
                      <select class="form-control" name="year" id="select-year" required style="cursor: pointer;">
                        <option value="">Select year</option>
                        <option value="new-year">Enter a new year</option>
                        <?php
                        while ($fetch_year_row = mysqli_fetch_assoc($fetch_year_res)) {
                        ?>
                          <option <?php if ($row['year'] == $fetch_year_row['year']) {
                                    echo "selected";
                                  } ?> value="<?= $fetch_year_row['year'] ?>"><?= $fetch_year_row['year'] ?></option>
                        <?php
                        }
                        ?>
                      </select>
                      <input type="text" class="form-control d-none" id="select-year-input" placeholder="Enter year">
                    <?php
                    }
                    ?>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" value="<?= $row['date'] ?>" class="form-control" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Location</label>

                    <?php
                    if (mysqli_num_rows($fetch_location_res) > 0) {
                    ?>
                      <select class="form-control" name="location" id="select-location" required style="cursor: pointer;">
                        <option value="">Select location</option>
                        <option value="new-location">Enter a new location</option>
                        <?php
                        while ($fetch_location_row = mysqli_fetch_assoc($fetch_location_res)) {
                        ?>
                          <option <?php if ($fetch_location_row['location'] == $row['location']) {
                                    echo "selected";
                                  } ?> value="<?= $fetch_location_row['location'] ?>"><?= $fetch_location_row['location'] ?></option>
                        <?php
                        }
                        ?>
                      </select>
                      <input type="text" class="form-control d-none" id="select-location-input" placeholder="Enter Location">
                    <?php
                    }
                    ?>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Location Coordinate</label>
                    <input type="text" name="coordinate" value="<?= $row['coordinate'] ?>" class="form-control" placeholder="Enter Coordinate">
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" placeholder="Write Description" rows="5"><?= $row['description'] ?></textarea>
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
                  <h3 class="text-primary my-3">Photographs</h3>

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

  // Select Year Dropdown manage
  $("#select-year").on("change", function() {
    let val = $(this).val();
    if (val === "new-year") {
      $(this).hide().removeAttr("name").prop("required", false);

      $("#select-year-input")
        .removeClass("d-none")
        .attr("name", "year")
        .prop("required", true)
        .focus();
    }
  })

  // Select Location Dropdown manage
  $("#select-location").on("change", function() {
    let val = $(this).val();
    if (val === "new-location") {
      $(this).hide().removeAttr("name").prop("required", false);

      $("#select-location-input")
        .removeClass("d-none")
        .attr("name", "location")
        .prop("required", true)
        .focus();
    }
  })

  // Update Form
  $("#data-form").submit(function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    $.ajax({
      url: "api/edit-photograph.php",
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