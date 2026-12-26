    <!-- Footer -->
    <section class="footer">
        <div class="container">
            <div class="row">

                <div class="col-sm-6 col-md-3">
                    <div class="footer-item">
                        <img class="logo" src="assets/image/logo.png" alt="">
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Provident, velit?</p>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="footer-item">
                        <h2>প্রয়োজনীয় লিংক</h2>
                        <ul>
                            <li><a href="#">সব শাড়ি</a></li>
                            <li><a href="#">অফার</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="footer-item">
                        <h2>সহায়তা</h2>
                        <ul>
                            <li><a href="#">আমাদের গল্প</a></li>
                            <li><a href="#">যোগাযোগ</a></li>
                            <li><a href="#">নীতিমালা</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="footer-item">
                        <h2>কথা বলি</h2>
                        <ul>
                            <li><a href="#"><i class="fa-solid fa-phone"></i> +8801521-457845</a></li>
                            <li><a href="#"><i class="fa-brands fa-facebook-messenger"></i> মেসেন্জার</a></li>
                            <li><a href="#"><i class="fa-brands fa-square-whatsapp fs-5"></i> হোয়াটসঅ্যাপ</a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <script>
        //Whatsapp Order
        $(document).on('click', '.whatsapp-order', function() {

            let productId = $(this).data('id');

            // Selected Color
            let selectedColor = $('input[name="color"]:checked').val() || '';

            // Custom Color 
            let customColor = ($('#custom-color').val() || '').trim();

            let color = customColor || selectedColor;


            // Selected Size
            let selectedSize = $('input[name="size"]:checked').val() || '';

            // Custom Size
            let customSize = ($('#custom-size').val() || '').trim();

            let size = customSize || selectedSize;


            $.ajax({
                url: 'api/whatsapp-order.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    product_id: productId,
                    color: color,
                    size: size
                },
                success: function(response) {

                    if (response.status === 'success') {
                        window.open(response.whatsapp_url, '_blank');
                    } else {
                        alert(response.message);
                    }

                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong!');
                }
            });

        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous"></script>
    </body>

    </html>