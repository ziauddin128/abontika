<?php
require "top.php";

//Get product details
if (isset($_GET['slug'])) {
    $slug = $_GET['slug'];
    $sql = "SELECT * FROM products WHERE slug = '$slug'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Get some related products from the same category
        $category_id = $row['category'];
        $category_sql = "SELECT * FROM products WHERE category = '$category_id' AND slug != '$slug' LIMIT 4";
        $category_result = mysqli_query($conn, $category_sql);
    } else {
        redirect("index");
    }
} else {
    redirect("index");
}


?>

<!-- Products Title -->
<section class="product-category">
    <div class="product-category-in">
        <div class="container">
            <h1><?= $row['title'] ?></h1>
        </div>
    </div>
</section>

<!-- Product Details -->
<section class="product-details">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="product-det-img">
                    <div class="product-thumb">
                        <img src="admin/storage/<?= $row['thumbnail'] ?>" id="main-product-image" alt="<?= htmlspecialchars($row['title']) ?>" />
                    </div>
                    <div class="product-more-img">
                        <?php
                        $mediaFiles = json_decode($row['media_files'] ?? '[]', true) ?: [];
                        ?>
                        <img src="admin/storage/<?= $row['thumbnail'] ?>" class="img-fluid img-thumbnail product-gallery-img" alt="<?= htmlspecialchars($row['title']) ?>" />
                        <?php foreach ($mediaFiles as $image) { ?>

                            <img
                                class="img-fluid img-thumbnail product-gallery-img"
                                src="admin/storage/<?= htmlspecialchars($image) ?>"
                                alt="<?= htmlspecialchars($row['title']) ?>" />

                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <div class="product-det-desc">
                    <h1><?= $row['title'] ?></h1>
                    <h2>
                        <?php
                        if ($row['discount_price'] > 0) {
                            echo "<span style='text-decoration: line-through; color: gray'>" . $row['price'] . "৳</span>";
                            echo " <span>" . $row['discount_price'] . "৳</span>";
                        } else {
                            echo "<span>" . $row['discount_price'] . "৳</span>";
                        }
                        ?>
                    </h2>
                    <p><?= $row['description'] ?></p>

                    <hr>

                    <div class="row">
                        <div class="col-6 col-md-3">
                            <div class="product-color">
                                <h3>Color</h3>

                                <?php
                                $colors = json_decode($row['colors'] ?? '[]', true) ?: [];

                                foreach ($colors as $index => $color) {
                                ?>
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="color"
                                            id="color<?= $index ?>"
                                            value="<?= htmlspecialchars($color) ?>">
                                        <label class="form-check-label" for="color<?= $index ?>">
                                            <?= htmlspecialchars($color) ?>
                                        </label>
                                    </div>
                                <?php
                                }
                                ?>

                                <div class="mt-2">
                                    <input
                                        type="hidden"
                                        class="form-control"
                                        id="custom-color"
                                        placeholder="Or enter custom color">
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="product-color">
                                <h3>Size</h3>
                                <?php
                                $sizes = json_decode($row['sizes'] ?? '[]', true) ?: [];

                                foreach ($sizes as $index => $size) {
                                ?>
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="size"
                                            id="size<?= $index ?>"
                                            value="<?= htmlspecialchars($size) ?>">

                                        <label class="form-check-label" for="size<?= $index ?>">
                                            <?= htmlspecialchars($size) ?>
                                        </label>
                                    </div>
                                <?php
                                }
                                ?>

                                <div class="mt-2">
                                    <input
                                        type="hidden"
                                        class="form-control"
                                        id="custom-size"
                                        placeholder="Or enter custom size">
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="banner-action-btns">
                        <a href="javascript:void(0)" data-id="<?= $row['id'] ?>" class="cmn-btns active whatsapp-order">Order Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- More you Like -->
<?php
if (mysqli_num_rows($category_result) > 0) {
?>
    <section class="products-gallery">
        <div class="container">


            <div class="section-header">
                <h1>You love to look</h1>
                <h6>হাতের কাজের ছোঁয়ায় চেনা সাজে নতুন প্রাণ</h6>
            </div>

            <div class="products-era">
                <div class="row">
                    <?php
                    while ($category_row = mysqli_fetch_assoc($category_result)) {
                    ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="product-item">
                                <div class="product-img">
                                    <div class="product-img-main">
                                        <img src="admin/storage/<?= $category_row['thumbnail'] ?>" alt="" />
                                    </div>
                                    <div class="product-img-hidden d-none">
                                        <img src="admin/storage/<?= $category_row['thumbnail'] ?>" alt="" />
                                    </div>
                                </div>
                                <div class="product-det">
                                    <h1><?= $category_row['title'] ?></h1>
                                    <h2>
                                        <?php
                                        if ($category_row['discount_price'] > 0) {
                                        ?>
                                            <span class="product-discount" style="text-decoration: line-through;">
                                                ৳ <?= htmlspecialchars($category_row['price']) ?>
                                            </span>

                                            <span class="product-price">
                                                ৳ <?= htmlspecialchars($category_row['discount_price']) ?>
                                            </span>
                                        <?php
                                        } else {
                                        ?>
                                            <span class="product-price">
                                                ৳ <?= htmlspecialchars($category_row['price']) ?>
                                            </span>
                                        <?php
                                        }
                                        ?>
                                    </h2>

                                    <div class="banner-action-btns">
                                        <a href="javascript:void(0)" data-id="<?= $category_row['id'] ?>" class="cmn-btns active whatsapp-order">Order Now</a>
                                        <a href="product?slug=<?= $category_row['slug'] ?>" class="cmn-btns inactive">More Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>

        </div>
    </section>
<?php
}
?>
<?php
require "footer.php";
?>

<script>
    $(document).ready(function() {

        $('.product-gallery-img').on('click', function() {

            let imageSrc = $(this).attr('src');

            $('#main-product-image').attr('src', imageSrc);

        });

    });
</script>