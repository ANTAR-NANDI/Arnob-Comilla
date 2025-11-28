<?php include('./header.php'); ?>

<?php include('./admin_menu.php'); ?>

<div class="change-page">
    <div class="container">
        <?php
            if(isset($_GET['insert_category'])) include('./insert_categories.php');
            if(isset($_GET['insert_brand'])) include('./insert_brands.php');
            if(isset($_GET['view_products'])) include('./view_products.php');
            if(isset($_GET['edit_product'])) include('./edit_product.php');
            if(isset($_GET['delete_product'])) include('./delete_product.php');
            if(isset($_GET['view_categories'])) include('./view_categories.php');
            if(isset($_GET['edit_category'])) include('./edit_category.php');
            if(isset($_GET['delete_category'])) include('./delete_category.php');
            if(isset($_GET['view_brands'])) include('./view_brands.php');
            if(isset($_GET['edit_brand'])) include('./edit_brand.php');
            if(isset($_GET['delete_brand'])) include('./delete_brand.php');
            if(isset($_GET['list_orders'])) include('./list_orders.php');
            if(isset($_GET['delete_order'])) include('./delete_order.php');
            if(isset($_GET['list_payments'])) include('./list_payments.php');
            if(isset($_GET['delete_payment'])) include('./delete_payment.php');
            if(isset($_GET['list_users'])) include('./list_users.php');
        ?>
    </div>
</div>

<?php include('./footer.php'); ?>
