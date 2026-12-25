<?php
require "shared/top.php";
?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Products</h1>
      </div>
    </div>
  </div>
</section>

<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">

        <div class="card">
          <div class="card-body">

            <a href="add-product" class="btn btn-primary mb-3">+ Add Product</a>

            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>SL</th>
                  <th>Category</th>
                  <th>Title</th>
                  <th>Thumbnail</th>
                  <th>Price</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>

              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<?php
require "shared/footer.php";
?>

<script>
  // Get data
  function getData() {
    $.ajax({
      url: "api/get-products.php",
      type: "GET",
      success: function(res) {

        if ($.fn.DataTable.isDataTable("#example1")) {
          $("#example1").DataTable().destroy();
        }
        $("#example1 tbody").html(res);

        $("#example1").DataTable({
          "responsive": true,
          "lengthChange": true,
          "autoWidth": false,
          // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
          "buttons": [],
          "lengthMenu": [5, 10, 20, 50],
          "pageLength": 20,
          "order": [
            [0, "asc"]
          ]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

      }
    })
  }

  getData();

  // Delete data
  $(document).on("click", "#delete-btn", function() {
    let id = $(this).data("id");

    Swal.fire({
      title: "Are you sure?",
      text: "You won't be able to revert this!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes, delete it!"
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "api/delete-product.php",
          type: "POST",
          data: {
            id
          },
          success: function(res) {
            let data = JSON.parse(res);
            if (data.success) {
              Swal.fire({
                title: "Success",
                text: data.message,
                icon: "success"
              });
              getData();
            } else {
              Swal.fire({
                title: "Failed",
                text: data.message,
                icon: "error"
              });
            }
          }
        })
      };
    });


  })
</script>