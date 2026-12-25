<?php
require "top.php";

$category_id = isset($_GET['category']) ? (int) $_GET['category'] : 0;


// Category Title
if ($category_id > 0) {
    $category_sql = "SELECT * FROM categories WHERE id = $category_id";
    $category_res = mysqli_query($conn, $category_sql);

    if (mysqli_num_rows($category_res) > 0) {
        $category_row = mysqli_fetch_assoc($category_res);
        $category_title = $category_row['title'];
    } else {
        $category_id = 0;
        $category_title = "All Products";
    }
} else {
    $category_title = "All Products";
}
 
?>

<!-- Products Category -->
<section class="product-category">
    <div class="product-category-in">
        <div class="container">
            <h1 id="category-title"><?= htmlspecialchars($category_title) ?></h1>
        </div>
    </div>
</section>

<!-- Product Gallery -->
<section class="products-gallery">
    <div class="container">

        <div class="product-filter">
            <p id="product-count">Loading products...</p>
            <div class="dropdown">
                <select id="sort-products" class="form-select  shadow-none outline-none" style="cursor: pointer">
                    <option value="latest">Sort By Latest</option>
                    <option value="oldest">Oldest</option>
                    <option value="high-low">High to Low</option>
                    <option value="low-high">Low to High</option>
                </select>
            </div>
        </div>

        <div class="products-era">
            <div class="row" id="products-container">
                <!-- Products will load here -->
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-end">
            <nav>
                <ul class="pagination" id="pagination-container">
                    <!-- Pagination will load here -->
                </ul>
            </nav>
        </div>

    </div>
</section>

<?php
require "footer.php";
?>

<script>
    $(document).ready(function() {

        let currentPage = 1;
        let categoryId = <?= $category_id ?>;
        let currentSort = 'latest';

        // Load Products
        function loadProducts(page = 1) {

            currentPage = page;

            $.ajax({
                url: 'api/get-products.php',
                type: 'GET',
                dataType: 'json',
                data: {
                    category: categoryId,
                    page: currentPage,
                    sort: currentSort
                },
                beforeSend: function() {
                    $('#products-container').html('<div class="col-12 text-center py-5">Loading products...</div>');
                },
                success: function(response) {

                    if (response.status === 'success') {

                        $('#products-container').html(response.html);
                        $('#pagination-container').html(response.pagination);
                        $('#product-count').text(response.count_text);

                    } else {
                        $('#products-container').html('<div class="col-12 text-center py-5">No products found!</div>');
                        $('#pagination-container').html('');
                        $('#product-count').text('Showing 0 results');
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    $('#products-container').html('<div class="col-12 text-center py-5">Something went wrong!</div>');
                }
            });
        }

        // Initial Load
        loadProducts();

        // Sorting
        $('#sort-products').on('change', function() {
            currentSort = $(this).val();
            loadProducts(1);
        });

        // Pagination
        $(document).on('click', '.ajax-page', function(e) {
            e.preventDefault();

            let page = $(this).data('page');

            if (page > 0) {
                loadProducts(page);
            }
        });

        // Category Click
        $(document).on('click', '.category-item', function(e) {

            let category = $(this).data('category');

            if (category === undefined) return;

            e.preventDefault();

            categoryId = category;
            currentPage = 1;

            let title = $(this).find('.category-title h1').text();

            $('#category-title').text(title);

            loadProducts(1);
        });

    });
</script>