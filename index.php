<?php include('./header.php'); ?>

    <!-- Start Landing Section -->
    <div class="landing">
        <div class="container">
            <div class="row m-0">
                <div class="col-lg-12 col-md-12 d-none d-sm-none d-md-block pt-md-4">
                    <div class="cover">
                        <span class="title">Iphone 14 series</span>
                        <span class="desc">Up to 10%<br />off Voucher</span>
                        <a href="./products.php">Shop now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Landing Section -->
    <!-- Start Category  -->
    <div class="category">
    <div class="container">
        <div class="categ-header">
            <div class="sub-title">
                <span class="shape"></span>
                <span class="title">Categories</span>
            </div>
            <h2>Browse By Category</h2>
        </div>

        <div class="cards">
            <?php getCategories_tab(); ?>
        </div>
    </div>
</div>

    <!-- End Category  -->
    <!-- Start Advertise  -->
    <div class="adver">
        <div class="container">
            <div class="cover">
                <span class="title">Categories</span>
                <span class="desc">Enhance Your<br />Music Experience</span>

                <button onclick="location.href='#'">
                    Buy Now!
                </button>
            </div>
        </div>
    </div>
    <!-- End Advertise  -->
    <!-- Start Products  -->
    <div class="products">
        <div class="container">
            <div class="categ-header">
                <div class="sub-title">
                    <span class="shape"></span>
                    <span class="title">Our Products</span>
                </div>
                <h2>Explore Our Products</h2>
            </div>
            <div class="row mb-3">
                <?php
                getProduct(3);
                getIPAddress();
                ?>
            </div>
            <div class="view d-flex justify-content-center align-items-center">
                <button onclick="location.href='./products.php'">View All Products</button>
            </div>
        </div>
    </div>
    <!-- End Products  -->














   <?php include('./footer.php'); ?>

    <script src="./assets/js/bootstrap.bundle.js"></script>
</body>

</html>