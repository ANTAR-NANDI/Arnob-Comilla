<?php
    include('../includes/connect.php');
    include('../functions/common_functions.php');
    session_start();
    if(isset($_SESSION['admin_username'])){
        $admin_name = $_SESSION['admin_username'];
        $get_admin_data = "SELECT * FROM `admin_table` WHERE admin_name = '$admin_name'";
        $get_admin_result = mysqli_query($con,$get_admin_data);
        $row_fetch_admin_data = mysqli_fetch_array($get_admin_result);
        $admin_name = $row_fetch_admin_data['admin_name'];
        $admin_image = $row_fetch_admin_data['admin_image'];
    }else{
        echo "<script>window.open('./admin_login.php','_self');</script>";
    }
?>
<?php
if(isset($_POST['insert_product'])){
    $product_title=$_POST['product_title'];
    $product_description=$_POST['product_description'];
    $product_keywords=$_POST['product_keywords'];
    $product_category=$_POST['product_category'];
    $product_brand=$_POST['product_brand'];
    $product_price=$_POST['product_price'];
    $product_status='true';
    //access images
    $product_image_one=$_FILES['product_image_one']['name'];
    $product_image_two=$_FILES['product_image_two']['name'];
    $product_image_three=$_FILES['product_image_three']['name'];
    //access images tmp name
    $temp_image_one=$_FILES['product_image_one']['tmp_name'];
    $temp_image_two=$_FILES['product_image_two']['tmp_name'];
    $temp_image_three=$_FILES['product_image_three']['tmp_name'];
    //checking empty condition
    if($product_title == '' || $product_description == '' || $product_keywords == '' || $product_category == '' || $product_brand == '' || empty($product_price) || empty($product_image_one) || empty($product_image_two) || empty($product_image_three)){
        echo "<script>alert(\"Fields should not be empty\");</script>";
        exit();
    }else{
        //move folders
        move_uploaded_file($temp_image_one,"./product_images/$product_image_one");
        move_uploaded_file($temp_image_two,"./product_images/$product_image_two");
        move_uploaded_file($temp_image_three,"./product_images/$product_image_three");
        //insert query in db
        $insert_query = "INSERT INTO `products` (product_title,product_description,product_keywords,category_id,brand_id,product_image_one,product_image_two,product_image_three,product_price,date,status) VALUES ('$product_title','$product_description','$product_keywords','$product_category','$product_brand','$product_image_one','$product_image_two','$product_image_three','$product_price',NOW(),'$product_status')";
        $insert_result=mysqli_query($con,$insert_query);
        if($insert_result){
        echo "<script>alert(\"Product Inserted Successfully\");</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css" />
    <link rel="stylesheet" href="../assets/css/main.css" />
</head>

<body>
    <!-- upper-nav -->
    <div class="upper-nav primary-bg p-2 px-3 text-center text-break">
        <span>Admin Dashboard And Free Express Delivery</span>
    </div>
    <!-- upper-nav -->
    <!-- Start NavBar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">A1</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContentad" aria-controls="navbarSupportedContentad" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContentad">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Welcome <?php echo $admin_name;?></a>
                    </li>
                    <li class="nav-item">
                    <button class="btn btn-primary p-0 px-1">
                            <a href="./admin_logout.php" class="nav-link text-light">Logout</a>
                        </button>
                    </li>
                </ul>
                
            </div>
        </div>
    </nav>
    <!-- End NavBar -->
    <!-- Start Control Buttons -->
    <div class="control">
        <div class="container pt-4 pb-0">
            <div class="categ-header">
                <div class="sub-title">
                    <span class="shape"></span>
                    <span class="title">Admin Dashboard</span>
                </div>
                <h2>Manage Details Of Ecommerce</h2>
            </div>
            <div class="row align-items-center">
                <div class="col-md-2">
                    <div class="admin-image">
                        <a href="./index.php"><img src="./admin_images/<?php echo $admin_image;?>" class="img-thumbnail" alt="Admin Photo"></a>
                        <p><?php echo $admin_name;?></p>
                    </div>
                </div>
                <div class="col-md-10">
                    <div class="buttons">
                        <button class="btn btn-outline-primary m-2">
                            <a href="./insert_product.php" class="nav-link">Insert Products</a>
                        </button>
                        <button class="btn btn-outline-primary m-2">
                            <a href="index.php?view_products" class="nav-link">View Products</a>
                        </button>
                        <button class="btn btn-outline-primary m-2">
                            <a href="index.php?insert_category" class="nav-link">Insert Categories</a>
                        </button>
                        <button class="btn btn-outline-primary m-2">
                            <a href="index.php?view_categories" class="nav-link">View Categories</a>
                        </button>
                        <button class="btn btn-outline-primary m-2">
                            <a href="index.php?insert_brand" class="nav-link">Insert Brands</a>
                        </button>
                        <button class="btn btn-outline-primary m-2">
                            <a href="index.php?view_brands" class="nav-link">View Brands</a>
                        </button>
                        <button class="btn btn-outline-primary m-2">
                            <a href="index.php?list_orders" class="nav-link">All Orders</a>
                        </button>
                        <button class="btn btn-outline-primary m-2">
                            <a href="index.php?list_payments" class="nav-link">All Payments</a>
                        </button>
                        <button class="btn btn-outline-primary m-2">
                            <a href="index.php?list_users" class="nav-link">List Users</a>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Control Buttons -->
        <!-- divider  -->
    <div class="container">
        <div class="divider"></div>
    </div>

    <div class="container py-4 px-2">
        <div class="categ-header text-center mb-4">
            <!-- <div class="sub-title">
                    <span class="shape"></span>
                    <span class="title">Admin Dashboard</span>
                </div> -->
            <h2>Insert Products</h2>
        </div>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <!-- title -->
                    <div class="form-outline mb-4">
                        <label for="product_title" class="form-label">Product Title</label>
                        <input type="text" placeholder="Enter Product Title" name="product_title" id="product_title" class="form-control" autocomplete="off" required>
                    </div>
                    <!-- description -->
                    <div class="form-outline mb-4">
                        <label for="product_description" class="form-label">Product Description</label>
                        <input type="text" placeholder="Enter Product Description" name="product_description" id="product_description" class="form-control" autocomplete="off" required>
                    </div>
                    <!-- keywords -->
                    <div class="form-outline mb-4">
                        <label for="product_keywords" class="form-label">Product Keywords</label>
                        <input type="text" placeholder="Enter Product Keywords" name="product_keywords" id="product_keywords" class="form-control" autocomplete="off" required>
                    </div>
                    <!-- categories -->
                    <div class="form-outline mb-4">
                        <select required class="form-select" name="product_category" id="product_category">
                            <option selected disabled>Select a Cateogry</option>
                            <?php
                            $select_query = 'SELECT * FROM `categories`';
                            $select_result = mysqli_query($con, $select_query);
                            while ($row = mysqli_fetch_assoc($select_result)) {
                                $category_title = $row['category_title'];
                                $category_id = $row['category_id'];
                                echo "
                                        <option value='$category_id'>$category_title</option>
                                        ";
                            }
                            ?>
                        </select>
                    </div>
                    <!-- brands -->
                    <div class="form-outline mb-4">
                        <select required class="form-select" name="product_brand" id="product_brand">
                            <option selected disabled>Select a Brand</option>
                            <?php
                            $select_query = 'SELECT * FROM `brands`';
                            $select_result = mysqli_query($con, $select_query);
                            while ($row = mysqli_fetch_assoc($select_result)) {
                                $brand_title = $row['brand_title'];
                                $brand_id = $row['brand_id'];
                                echo "
                                        <option value='$brand_id'>$brand_title</option>
                                        ";
                            }
                            ?>
                        </select>
                    </div>
                    <!-- Image one -->
                    <div class="form-outline mb-4">
                        <label for="product_image_one" class="form-label">Product Image One</label>
                        <input type="file" name="product_image_one" id="product_image_one" class="form-control" required>
                    </div>
                    <!-- Image two -->
                    <div class="form-outline mb-4">
                        <label for="product_image_two" class="form-label">Product Image Two</label>
                        <input type="file" name="product_image_two" id="product_image_two" class="form-control" required>
                    </div>
                    <!-- Image three -->
                    <div class="form-outline mb-4">
                        <label for="product_image_three" class="form-label">Product Image Three</label>
                        <input type="file" name="product_image_three" id="product_image_three" class="form-control" required>
                    </div>
                    <!-- Price -->
                    <div class="form-outline mb-4">
                        <label for="product_price" class="form-label">Product Price</label>
                        <input  type="number" placeholder="Enter Product Price" name="product_price" id="product_price" class="form-control" autocomplete="off" required>
                    </div>
                    <!--  -->
                    <div class="form-outline mb-4">
                        <input type="submit" value="Insert Product" name="insert_product" class="btn btn-primary">
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php include('./footer.php'); ?>
</body>

</html>