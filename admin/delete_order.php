<?php
include('../includes/connect.php');

if(isset($_GET['delete_order'])){
    $delete_order = intval($_GET['delete_order']);

    $delete_query = "DELETE FROM user_orders WHERE order_id = $delete_order";
    $delete_result = mysqli_query($con, $delete_query);

    if($delete_result){
        echo "<script>alert('Order deleted successfully');</script>";
        echo "<script>window.open('index.php?list_orders','_self');</script>";
    } else {
        echo "<script>alert('Delete failed');</script>";
    }
}
?>
