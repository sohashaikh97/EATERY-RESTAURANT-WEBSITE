<?php

if(isset($_POST['add'])){
  $fooditemimage = $_POST['fooditemimage'];
  $fooditemname = $_POST['fooditemname'];
  $fooditemprice = $_POST['fooditemprice'];
  $fooditemquantity =  1;



  $cart = mysqli_query($conn, "SELECT * FROM cart WHERE fooditem ='$fooditemname' ");
  

  if(mysqli_num_rows($cart) > 0){
    echo '<div class="alert alert-dismissible fade show" role="alert">
    <h4>added already</h4>
    <button type="button" class="btn nav-link 
    position-absolute top-50 end-0 translate-middle" 
    data-bs-dismiss="alert" aria-label="Close">
    <i class="uil uil-times"></i>
    </button>
    </div>';
  }
  else{
      $insert_into_cart =
   mysqli_query ($conn, "INSERT INTO cart (image, fooditem, price, quantity)
   VALUES ('$fooditemimage', '$fooditemname' , '$fooditemprice' ,'$fooditemquantity')");
    echo '<div class="alert alert-dismissible fade show" role="alert">
   <h4>added successfully</h4>
    <button type="button" class="btn nav-link 
   position-absolute top-50 end-0 translate-middle" 
    data-bs-dismiss="alert" aria-label="Close">
    <i class="uil uil-times"></i>
    </button>
   </div>';
 }
}

?>
