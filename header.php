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
    <link rel="stylesheet" href="media.css">


    
    <!-- icons -->
    <link rel="stylesheet"
    href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    
    
    <title>Eatery</title>
    </head>


<body data-bs-spy="scroll" data-bs-target=".main-navbar" 
data-bs-offset="0" class="scrollspy-example" tabindex="0">

<?php
@include 'config.php';
?>
<?php
@include 'cart-product-quantity.php';
?>

<!--header-->


<div class="header">
    <div class="d-flex bd-highlight">
        <div class="mail p-2 flex-grow-1">
            <a class="nav-link" href="#">
                <i class="uil uil-envelope">
                  eatery@mail.com
                </i>
            </a>
        </div>
        <div class="phone p-2">
            <a class="nav-link" href="#">
                <i class="uil uil-phone">
                  +991 349-892-22
                </i>
              </a>
        </div>
        <div class="link p-2">
            <a class="nav-link d-inline-flex px-0" href="#">
                <i class="uil uil-facebook-f"></i>
              </a>
          
            
              <a class="nav-link d-inline-flex px-0" href="#">
                <i class="uil uil-instagram"></i>
              </a>
           
            
              <a class="nav-link d-inline-flex px-0" href="#">
                <i class="uil uil-twitter-alt"></i>
              </a>
            
        </div>
    </div>
</div>





<!-- navbar -->

<section id="home">
    <nav class="navbar navbar-expand-lg main-navbar">
        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand" href="#home">
                <h2 class="mt-2">
                    <img class="logo mb-3" src="images/logo.png" alt="Eatery logo">
                    Eatery
                </h2>
            </a>

            <!-- CART ICON -->
            <?php
            $Select_cart_item = mysqli_query($conn, "SELECT * FROM cart")
                                or die("query failed");
            $row_count = mysqli_num_rows($Select_cart_item);
            ?>

            <div class="cart-icon ms-auto me-3">
                <a href="cart.php" class="nav-link">
                    <i class="uil uil-shopping-bag"></i>
                    <span class="number-of-order">
                        <?php echo $row_count; ?>
                    </span>
                </a>
            </div>

            <!-- MOBILE TOGGLER -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- NAVIGATION LINKS -->
            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav mx-auto mt-4 mb-3">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#aboutussection">about</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#menusection">menu</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#gallerysection">gallery</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contactsection">contact</a>
                    </li>
                </ul>

                <!-- RESERVATION BUTTON -->
                <div class="text-center mb-3 mb-lg-0">
                    <a class="btn nav-link px-3"
                       href="#reservationsection">
                        reservation
                    </a>
                </div>

            </div>

        </div>
    </nav>
</section>



<!-- js link -->
<script src="javascript.js" type="text/javascript"></script>

</body>
</html>