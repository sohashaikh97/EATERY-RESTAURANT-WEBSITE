<?php 


if(isset($_POST['sub'])){

  $update_fooditem_quantity = $_POST['update_fooditem_quantity'];
  $update_fooditem_id = $_POST['update_fooditem_id'];
  $update_fooditem_quantity--;

    if($update_fooditem_quantity <= 0){
    $update_fooditem_quantity = 0;
    }

  


   mysqli_query($conn, 
   "UPDATE cart SET quantity = '$update_fooditem_quantity' WHERE id='$update_fooditem_id' ")
    or die('query failed'); 
}



if(isset($_POST['add'])){

  $update_fooditem_quantity = $_POST['update_fooditem_quantity'];
  $update_fooditem_id = $_POST['update_fooditem_id'];
  $update_fooditem_quantity++;

  $update_query = 
  mysqli_query($conn, 
  "UPDATE cart SET quantity = '$update_fooditem_quantity' WHERE id='$update_fooditem_id' ")
  or die('query failed');


}

if(isset($_GET['delete'])){
   $delete_fooditem_id = $_GET['delete'];
   $delete_query = mysqli_query($conn, "DELETE FROM cart WHERE id = '$delete_fooditem_id' ");
  
}

?>


