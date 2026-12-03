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


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    </head>


<body>
<?php
@include 'config.php';
?>        
<?php 
@include 'adminbackend.php';
?>   
<?php 
@include 'header.php';
?>

<!-- add product -->

<div class="add-product">
  <div class="container pt-5 pb-5">
    <div class="row">
      <div class="form-card col-md-6 mx-auto">
        <div class="card">
          <div class="card-body pt-5 pb-5">
           <h4 class="text-center">add product</h4>

           <form id="productform" class="row g-3 menu-items-form" 
           action="" method="post" 
           enctype="multipart/form-data">
            
           <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Product Image</p>
            </label>
            <input type="file" class="form-control" name="productimage" 
            id="product_image" accept="image/png, image/jpg, image/jpeg" required>
            </div>

            <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Product Name</p>
            </label>
            <input type="text" class="form-control" name="productname" 
            id="product_name" placeholder="add product name*" required>
            </div>

            <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Product Price</p>
            </label>
            <input type="text" class="form-control" name="productprice" 
            id="product_price" placeholder="add product price*" required>
            </div>

            <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Category</p>
            </label>
            <select id="product_category" name="productcategory" 
            class="form-select" aria-label="Default select example" required>
            <option value="breakfast">Breakfast</option>
            <option value="lunch">Lunch</option>
            <option value="dinner">Dinner</option>
            <option value="drinks">Drinks</option>
            </select>
            </div>

            <div class="col-md-12 pt-3 mx-auto">
            <label class="form-label">
            <p>Product Description</p>
            </label>
            <textarea id="product_description" class="form-control" name="productdescription" rows="10" required></textarea>
            </div>
           
             
            <div>
              <button class="btn nav-link mx-auto mt-4" id="submitdetails"
              type="submit" name="submit_details">
                 SUBMIT
              </button>
            </div>

            
    
            </form>

          </div>
        </div>
      </div>


    </div>
  </div>
</div>


<!-- gallery -->


<!-- add product -->

<div class="add-product">
  <div class="container pt-5 pb-5">
    <div class="row">
      <div class="form-card col-md-6 mx-auto">
        <div class="card">
          <div class="card-body pt-5 pb-5">
           <h4 class="text-center">Upload Image</h4>

           <form id="productform" class="row g-3 menu-items-form" 
           action="" method="post" 
           enctype="multipart/form-data">
            
           <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Product Image</p>
            </label>
            <input type="file" class="form-control" name="productimage" 
            id="product_image" accept="image/png, image/jpg, image/jpeg" required>
            </div>
           
      

            <div class="col-md-6 pt-3">
            <label class="form-label">
            <p>Category</p>
            </label>
            <select id="product_category" name="imagecategory" 
            class="form-select" aria-label="Default select example" required>
            <option value="breakfast">Breakfast</option>
            <option value="lunch">Lunch</option>
            <option value="dinner">Dinner</option>
            <option value="drinks">Drinks</option>
            </select>
            </div>
            

              
            <div>
              <button class="btn nav-link mx-auto mt-4" id="submitdetails"
              type="submit" name="upload_image">
               upload
              </button>
            </div>

            
    
            </form>

          </div>
        </div>
      </div>


    </div>
  </div>
</div>


<!-- js link -->
<script src="js.js" type="text/javascript"></script>
</body>
</html>