<?php
require "shared/top.php";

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
        <h1>Add Photograph</h1>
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
                          <option value="<?= $fetch_year_row['year'] ?>"><?= $fetch_year_row['year'] ?></option>
                        <?php
                        }
                        ?>
                      </select>

                      <input type="text" class="form-control d-none" id="select-year-input" placeholder="Enter year">
                    <?php
                    } else {
                    ?>
                      <input type="text" name="year" class="form-control" required placeholder="Enter year">
                    <?php
                    }
                    ?>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" required>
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
                          <option value="<?= $fetch_location_row['location'] ?>"><?= $fetch_location_row['location'] ?></option>
                        <?php
                        }
                        ?>
                      </select>
                      <input type="text" class="form-control d-none" id="select-location-input" placeholder="Enter Location">
                    <?php
                    } else {
                    ?>
                      <input type="text" name="location" class="form-control" required placeholder="Enter Location">
                    <?php
                    }
                    ?>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Location Coordinate</label>
                    <input type="text" name="coordinate" class="form-control" placeholder="Enter Coordinate">
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" placeholder="Write Description" rows="5"></textarea>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*" class="form-control h-100" required style="cursor: pointer">
                  </div>
                </div>

                <div class="col-md-12">
                  <h3 class="text-primary my-3">Photographs</h3>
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

  // Add Form
  $("#data-form").submit(function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    $.ajax({
      url: "api/add-photograph.php",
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