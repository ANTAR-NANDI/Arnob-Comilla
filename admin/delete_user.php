<?php
include('../includes/connect.php');

if(isset($_GET['delete_user'])){
    $delete_id = intval($_GET['delete_user']);

    $delete_query = "DELETE FROM user_table WHERE user_id = $delete_id";
    $delete_result = mysqli_query($con, $delete_query);

    if($delete_result){
        echo "<script>alert('User deleted successfully');</script>";
        echo "<script>window.open('index.php?list_users','_self');</script>";
    } else {
        echo "<script>alert('Delete failed');</script>";
    }
}
?>
