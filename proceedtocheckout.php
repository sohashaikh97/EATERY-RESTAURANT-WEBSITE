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
    
    <title>Checkout</title>
    </head>


<body>

 
<?php
@include 'config.php';
?>
<?php
@include 'cart-product-quantity.php';
?>
<?php
@include 'confirmorder.php';
?>


<!-- checkout -->


<div class="checkout">
  <div class="container pt-5 pb-5">

  <div class="col-md-6 text-center mx-auto">
        <a class="navbar-brand" href="#">
          <h2 class="mt-2">
            <img class="logo mb-3" src="images/logo.png">
            Eatery
          </h2>
        </a>
  </div>


  
    <div class="row row-cols-1 row-cols-md g-2">

    <div class="order col-lg-6 px-2 mt-5">
          
      <?php
            $sql = "SELECT * FROM cart";
            $cart= $conn->query($sql);
            $total = 0;
            if(mysqli_num_rows($cart) > 0){
            while($cart_list = mysqli_fetch_assoc($cart)){
      ?>
           
        <form action="" method="post">
           
                <div class="menu-card card">
                   <div class="d-flex">
                     
                     <div class="flex-grow-1 ms-2">
                     <h4 class="ms-2 pb-2 d-flex justify-content-between border-bottom">
                     <span>
                     <?php echo $cart_list['quantity']; ?>
                     x
                     <?php echo $cart_list['fooditem']; ?>
                    </span> 
                     </h4>
                    </div>

                     <div class="p-2">
                     <h4>$<?php echo $cart_list['price']; ?></h4>
                     </div>

                    </div>
                </div>
                
                
                <input type="hidden" value="<?php echo $sub_total = 
                 number_format($cart_list["price"]*$cart_list["quantity"]); ?>">

           
        </form>
    <?php
     $total+=$sub_total;
         };
        };
    ?>
         
            <div class="d-flex border mt-5">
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
   
    </div>   
         
        



      <div class="form-card col-lg-6 px-2">
        <div class="checkout-form card">
          <div class="card-body pt-5 pb-5">
           <h4 class="text-center">enter your details</h4>

           <form id="productform" class="row g-3 menu-items-form" 
           action="" method="post" 
           enctype="multipart/form-data">
            
           <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Name</p>
            </label>
            <input type="text" class="form-control" name="name" 
            id="your_name" placeholder="name*" required>
            </div>

            <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Last Name</p>
            </label>
            <input type="text" class="form-control" name="lastname" 
            id="last_name" placeholder="last name*" required>
            </div>

            <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Contact</p>
            </label>
            <input type="text" class="form-control" name="contactnumber" 
            id="mobile_number" placeholder="Enter Mobile Number*" required>
            </div>

            <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Email</p>
            </label>
            <input type="text" class="form-control" name="email" 
            id="email" placeholder="Enter Your Email*" required>
            </div>

            <div class="col-md-12 pt-3 mx-auto">
            <label class="form-label">
            <p>Address</p>
            </label>
            <input type="text" class="form-control" name="address" 
            id="address" placeholder="Enter Your Address*" required>
            </div>

            <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Payment</p>
            </label>
            <select id="payment" name="payment" 
            class="form-select" aria-label="Default select example" required>
            <option value="Cash">Cash</option>
            </select>
            </div>
            
            <div class="col-md-12 pt-3">
            <button class="btn nav-link mx-auto mt-4" id="submitdetails"
               type="submit" name="confirm_order">
                 confirm order
            </button>
            </div>
            <input type="hidden" name="total" value="<?php echo $grandtotal; ?>">
            </form>

          </div>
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