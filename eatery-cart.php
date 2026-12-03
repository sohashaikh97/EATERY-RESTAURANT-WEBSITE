<!doctype html>
<html lang="en">
    <head>

    <!-- meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   

    <!-- Bootstrap CSS - js links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
   
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    
    <!-- google font link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Belanosima:wght@400;600;700&display=swap" rel="stylesheet">


    <!-- css link -->
    <link rel="stylesheet" href="style.css">


    
    <!-- icons -->
    <link rel="stylesheet"
    href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    
    
    <title>Eatery - admin</title>
    </head>


<body>
<?php
@include 'config.php';
?>
<?php
@include 'header.php';
?>
<?php 


if(isset($_POST['update_quantity'])){

  $update_fooditem_quantity = $_POST['update_fooditem_quantity'];
  $update_fooditem_id = $_POST['update_fooditem_id'];
 
 

  mysqli_query($conn, 
  "UPDATE cart SET quantity = '$update_fooditem_quantity' WHERE id='$update_fooditem_id' ")
   or die('query failed'); 
}
?>


<!--cart image -->


<div class="cart-image">
  <div class="container pt-5 pb-5">
    
    <div class="row text-center">

      <div class="menu-text-col col-lg-12 px-2">
      <h1>view our menu</h1>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
        sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
      </p>
      </div>

    </div>
  </div>
</div>




<!-- cart list -->


<div class="cart-list">
  <div class="container pt-5 pb-5">
    
  <div class="row row-cols-1 row-cols-md g-2">
      <h3>Cart</h3>

      <?php
            $sql = "SELECT * FROM cart";
            $cart= $conn->query($sql);
            $total = 0;
            if(mysqli_num_rows($cart) > 0){
            while($cart_list = mysqli_fetch_assoc($cart)){
      ?>
           
      <form action="" method="post">
            <div class="col">
                <div class="menu-card card">
                   <div class="d-flex">
                     <div class="flex-shrink-0 p-1">
                     <img src="images/<?php echo $cart_list['image']; ?>" alt="..." width="80px">
                     </div>

                     <div class="flex-grow-1 ms-2">
                     <h4 class="ms-2 pb-2 d-flex justify-content-between border-bottom">
                     <span><?php echo $cart_list['fooditem']; ?></span> 
                     </h4>
                     

                     <form method="POST" action="">
                      <div class="d-inline-flex input-group ms-2">
                      <input class="text-center" type="number" value="<?php echo $cart_list['quantity']; ?>">
                        

                         <!-- hidden quantity & id -->
                         <input type="hidden" name="update_fooditem_quantity"
                         min="1" max="500"
                         value="<?php echo $cart_list['quantity']; ?>">

                         <input type="hidden" name="update_fooditem_id" 
                         value="<?php echo $cart_list['id']; ?>">

                         <input type="hidden" value="<?php echo $sub_total = 
                         number_format($cart_list["price"]*$cart_list["quantity"]); ?>">

                      </div>
                     </div>

                     <div class="p-2">
                     <h4>$<?php echo $cart_list['price']; ?></h4>
                      
                    
                     <a href="cart.php?delete=<?php echo $cart_list['id']; ?>"
                     class="quantity-btn position-absolute end-0"
                      onclick="return confirm('are you sure you want to delete this from the cart ?');">
                     <i class="px-2 uil uil-trash"></i></a>
                     </a>

                     </div>
                    </div>
                  </div>
              </div>
           </form>
            <button type="button" class="btn nav-link px-4 mt-5 mx-auto" name="update_quantity">
              check total
            </button> 
           
           <?php
                 $total+=$sub_total;
                }}
          ?>
          <!--<h4><a href="products.php" class="option">continue</a></h4>-->
         
          <div class="col-md-6 mt-2 mx-auto">
           
            <div class="d-flex border">
               <div class="p-2 flex-grow-1 bd-highlight"><h4>total</h4></div>
               <div class="p-2 bd-highlight"><h4> $ <?php echo $total; ?></h4></div>
            </div>


            <?php
             $shipping = 200;
            ?>
            <form action="" method="post">
            <div class="d-flex border">
               <div class="p-2 flex-grow-1 bd-highlight"><h4>Delivery Charges</h4></div>
               <div class="p-2 bd-highlight">
               <h4> $ <?php echo $shipping;?></h4>
               </div>
            </div>


            <input type="hidden" value="<?php echo $grandtotal = 
              number_format( $total+$shipping); ?>">
             <?php
                 if($total <= 0){
                  $grandtotal = 0;}
              ?>
            </form>
            
            <div class="d-flex border">
               <div class="p-2 flex-grow-1 bd-highlight"><h4>Grand total</h4></div>
               <div class="p-2 bd-highlight"><h4> $ <?php echo $grandtotal; ?></h4></div>
            </div>
            <button type="button" class="btn nav-link px-4 mt-5 mx-auto">
               proceed to checkout
            </button>  
              

          </div>
          </div>
    </div>
  </div>
</div>



    

<!-- js link -->
<script src="js.js" type="text/javascript"></script>
</body>
</html>