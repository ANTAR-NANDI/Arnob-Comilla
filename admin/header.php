<?php
include('../includes/connect.php');
include('../functions/common_functions.php');
session_start();

if(!isset($_SESSION['admin_username'])){
    echo "<script>window.open('./admin_login.php','_self');</script>";
    exit();
}

$admin_name = $_SESSION['admin_username'];
$get_admin_data = "SELECT * FROM `admin_table` WHERE admin_name = '$admin_name'";
$get_admin_result = mysqli_query($con,$get_admin_data);
$row_fetch_admin_data = mysqli_fetch_array($get_admin_result);

$admin_name = $row_fetch_admin_data['admin_name'];
$admin_image = $row_fetch_admin_data['admin_image'];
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

<!-- Top Upper Banner -->
<div class="upper-nav primary-bg p-2 px-3 text-center text-break">
    <span>Admin Dashboard And Free Express Delivery</span>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand fw-bold" href="./index.php">QuickCart</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">Welcome <?php echo $admin_name; ?></span>
                </li>
                <li class="nav-item">
                    <a href="./admin_logout.php" class="btn btn-primary text-light">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
