<!doctype html>
<html lang="en">
    <head>

    <!-- meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   

    <!-- Bootstrap CSS - js links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
   
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" 
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" 
    crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" 
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" 
    crossorigin="anonymous"></script>

    
    <!-- google font link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Belanosima:wght@400;600;700&display=swap" rel="stylesheet">


    <!-- css link -->
    <link rel="stylesheet" href="style.css">


    
    <!-- icons -->
    <link rel="stylesheet"
    href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    
    <title>Cart</title>
    </head>


<body>
 
<?php
@include 'config.php';
?>
<?php
@include 'cart-product-quantity.php';
?>



<!-- cart image -->


<div class="cart-image">
  <div class="container pt-5 pb-5">
    
    <div class="row text-center">

      <div class="cart-text-col col-lg-12 px-2">
      <h1>view your cart</h1>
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
                      <div class="d-inline-flex input-group">
                         <button type="submit" name="sub" class="quantity-btn ms-2">
                          <i class="uil uil-minus"></i>
                         </button>
                        
                         <h4 class="align-self-center px-3">
                         <span><?php echo $cart_list['quantity']; ?></span> 
                         </h4>

                         <button type="submit" name="add" class="quantity-btn">
                          <i class="uil uil-plus"></i>
                         </button>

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
           
           
           <?php
                 $total+=$sub_total;
                }}
          ?>
          <!--<h4><a href="products.php" class="option">continue</a></h4>-->
         
          <div class="col-md-6 mt-5 mx-auto">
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
            
            
            <div class="d-flex border">
               <div class="p-2 flex-grow-1 bd-highlight"><h4>Grand total</h4></div>
               <div class="p-2 bd-highlight"><h4> $ <?php echo $grandtotal; ?></h4></div>
            </div>
            </form>
            <?php
          
            if($total <= 0){
             $grandtotal = 0;
        
            echo '
            <button type="button" class="btn nav-link px-4 mt-5 mx-auto" name="proceedtocheckout" disabled>
            proceed to checkout
            </button> ';
            }
            else{
              echo '
               <div class="d-flex pt-5">
               <a href="proceedtocheckout.php" class="btn nav-link mx-auto <?= ($grandtotal > 1) ?>">
               proceed to checkout</a></div>';
             }
            ?>
              

          </div>
          </div>
    </div>
  </div>
</div>



<!--footer-->


<div class="footer">
  <div class="container pt-5 pb-5">
    <div class="row">
     


      <div class="col-md-4 text-center">  
        <h4>Opening hours</h4>
        <p>
          Mon - thurs
          <br>
          9AM - 10PM
          
          <br> 

          Fri- Sat
          <br>
          10AM - 10PM

          <br>

          Sunday
          <br>
          12AM - 11PM
        </p>
      </div><!--opening hours-->


       
      <div class="col-md-4 text-center">
        <a class="navbar-brand" href="#">
          <h2 class="mt-2">
            <img class="logo mb-3" src="images/logo.png">
            Eatery
          </h2>

          <p class="text-break">Copyright © Eatery by the coder</p>
        </a>
      </div>



      <div class="col-md-4 text-center">  
        <h4>address</h4>
        <p>
          180 Fluvanna Ave, Jamestown, 
          <br>NY 14701, United States
        </p>
        
        <a class="nav-link" href="#blog">
          <i class="uil uil-envelope">
          info@mail.com
          </i>
        </a>
    
        <a class="nav-link" href="#blog">
          <i class="uil uil-phone">
          +991 349-892-22
          </i>
        </a>

        <a class="nav-link d-inline-flex px-0" href="#">
          <i class="uil uil-facebook-f"></i>
          </a>
            
              
          <a class="nav-link d-inline-flex px-0" href="#">
          <i class="uil uil-instagram"></i>
          </a>
             
              
          <a class="nav-link d-inline-flex px-0" href="#">
          <i class="uil uil-twitter-alt"></i>
          </a>
      </div><!--address-->
    
    </div>   
  </div><!--container-->
</div><!--footer-->


<!-- js link -->
<script src="javascript.js" type="text/javascript"></script>

</body>
</html>