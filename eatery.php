<?php
@include 'config.php';
@include 'addtocart.php';
@include 'reservation.php';
?>
<?php
@include 'header.php';
?>




<!-- carousel -->

<section>
<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
  <div class="carousel-inner">
     
   
   <div class="carousel-item active">
     <div class="sliderimage-1">
     <div class="carousel-caption">
     
     <h2 class="mt-2">
      welcome to
     </h2>

     <h2>
      <img class="logo mb-3" src="images/logo.png">
      Eatery
     </h2>
    
     <h1>A pinch of passion in every dish.</h1>
     <p>Once you try it, you will love it</p>
     <button class="btn nav-link px-4 mt-4 mx-auto" type="button">
       RESERVATION
      </button>
     </div>
     </div>
   </div>


   <div class="carousel-item">
     <div class="sliderimage-2">
     <div class="carousel-caption">

      <h2 class="mt-2">
        welcome to
       </h2>
  
       <h2>
        <img class="logo mb-3" src="images/logo.png">
        Eatery
       </h2>
      
     <h1>Creativity is always on our menu.</h1>
     <p>Once you try it, you will love it</p>
    
     <button class="btn nav-link px-4 mt-4 mx-auto" type="button">
       RESERVATION
     </button>
     
     </div>
     </div>
   </div>


   <div class="carousel-item">
     <div class="sliderimage-3">
      <div class="carousel-caption">
        <h2 class="mt-2">
          welcome to
         </h2>
    
         <h2>
          <img class="logo mb-3" src="images/logo.png">
          Eatery
         </h2>
        
      <h1>Fulfill your comfort food cravings.</h1>
      <p>Once you try it, you will love it</p>
      <button class="btn nav-link px-4 mt-4 mx-auto" type="button">
       RESERVATION
      </button>
      </div>
      </div>
    </div>


   </div>
   
 
   <a class="carousel-control-prev mx-5" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
     <i class="uil uil-angle-double-left"></i>
   </a>
  
   <a class="carousel-control-next mx-5" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
     <i class="uil uil-angle-double-right"></i>
   </a>
</div>
</section>



<!-- about us -->


<section id="aboutussection">
<div class="aboutus">
  <div class="container pt-5 pb-5">
    <div class="row">
      <div class="col-lg-6 col-md-12">
        <img src="images/aboutus-image-1.jpg" class="img-fluid">
      </div>  
      
      <div class="col-lg-6 align-self-center">  
        <h3>
          discover our story
        </h3>
        <p class="text-center">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
        sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
        Ut enim ad minim veniam, quis nostrud exercitation ullamco 
        laboris nisi ut aliquip ex ea commodo consequat. 
        Duis aute irure dolor in reprehenderit in voluptate 
        velit esse cillum dolore eu fugiat nulla pariatur. 
        Excepteur sint occaecat cupidatat non proident, 
        sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>

         <button type="button" class="btn nav-link px-4 mt-5 mx-auto">
           read more
         </button>      
      </div>  
    </div>
  </div>
</div>
</section>


<!-- menu -->


<section class="menu_section" id="menusection">
<div class="menu">
  <div class="container pt-5 pb-5">
    
    <div class="row">
      <h3>our menu</h3>
      <p class="text-center">Welcome! May the best food find your appetite.</p>
      <div class="menu-catogeries mx-auto mt-5 p-2">


        <div class="list-group" id="list-tab" role="tablist">

          
          <ul class="nav justify-content-center">
              <li class="nav-item">
                <a class="list-group-item list-group-item-action active" id="list-breakfast-list" 
                data-bs-toggle="list" href="#list-breakfast"
                 role="tab" aria-controls="list-breakfast">Breakfast</a>
              </li>
  
              <li class="nav-item">
                <a class="list-group-item list-group-item-action" id="list-lunch-list" 
                data-bs-toggle="list" href="#list-lunch" 
                role="tab" aria-controls="list-lunch">Lunch</a>
              </li>
  
              <li class="nav-item">
                <a class="list-group-item list-group-item-action" id="list-dinner-list" 
                data-bs-toggle="list" href="#list-dinner" 
                role="tab" aria-controls="list-lunch">Dinner</a>
              </li>
  
              <li class="nav-item">
                <a class="list-group-item list-group-item-action" id="list-drinks-list" 
                data-bs-toggle="list" href="#list-drinks" 
                role="tab" aria-controls="list-drinks">Drinks</a>
              </li>
          </ul>
        </div>

      </div>

     
      <div class="col-12 mt-5">
        <div class="tab-content" id="nav-tabContent">

          <!-- breakfast-->
          <div class="tab-pane fade show active" id="list-breakfast" role="tabpanel" aria-labelledby="list-breakfast-list">
                
            <div class="row row-cols-1 row-cols-md-2 g-2"><!--breakfast row-->
             
            <?php
            $sql = "SELECT * FROM menulist WHERE category='breakfast' LIMIT 6";
            $breakfast = $conn->query($sql);

            if(mysqli_num_rows($breakfast) > 0){
                       while($row = mysqli_fetch_assoc($breakfast)){

            ?>
            
            <form action="" method="post">
            <div class="col">
                <div class="menu-card card">
                  <div class="d-flex">

                     <div class="flex-shrink-0 p-1">
                     <img src="images/<?php echo $row["image"]; ?>" alt="..." width="80px">
                     </div>

                     <div class="flex-grow-1 ms-2">
                     <h4 class="pt-2 d-flex justify-content-between border-bottom">
                     <span><?php echo $row["fooditem"]; ?></span> 
                     </h4>
                     <small>
                     <p><?php echo $row["description"]; ?></p>
                     </small>
                     </div>

                     <div class="p-2">
                     <h4>$<?php echo $row["price"]; ?></h4>
                     <button class="btn nav-link px-3" type="submit" name="add">
                          <i class="uil uil-shopping-bag"></i>
                     </button>

                     <input type="hidden" name="fooditemimage" value="<?php echo $row["image"]; ?>">
                     <input type="hidden" name="fooditemname" value="<?php echo $row["fooditem"]; ?>">
                     <input type="hidden" name="fooditemprice" value="<?php echo $row["price"]; ?>">
                     <input type="hidden" name="charges" value="<?php echo $row["charges"]; ?>">
                      
                     </div>

                    </div>
                  </div>
            </div>  
          </form>
             
            <?php
            };
          };
            ?>
            </div><!--breakfast row-->
          </div><!--tabpane breakfast-->
         

          <!-- lunch-->

          <div class="tab-pane fade" id="list-lunch" role="tabpanel" aria-labelledby="list-lunch-list">
            
                   
            <div class="row row-cols-1 row-cols-md-2 g-2"><!--lunch row-->
            <?php
            $sql = "SELECT * FROM menulist WHERE category='lunch' LIMIT 6";
            $lunch = $conn->query($sql);

            if(mysqli_num_rows($lunch) > 0){
                       while($row = mysqli_fetch_assoc($lunch)){

              ?>
            
            <form action="" method="post">
            <div class="col">
                <div class="menu-card card">
                  <div class="d-flex">

                     <div class="flex-shrink-0 p-1">
                     <img src="images/<?php echo $row["image"]; ?>" alt="..." width="80px">
                     </div>

                     <div class="flex-grow-1 ms-2">
                     <h4 class="pt-2 d-flex justify-content-between border-bottom">
                     <span><?php echo $row["fooditem"]; ?></span> 
                     </h4>
                     <small>
                     <p><?php echo $row["description"]; ?></p>
                     </small>
                     </div>

                     <div class="p-2">
                     <h4>$<?php echo $row["price"]; ?></h4>
                     <button class="btn nav-link px-3" type="submit" name="add">
                          <i class="uil uil-shopping-bag"></i>
                     </button>

                     <input type="hidden" name="fooditemimage" value="<?php echo $row["image"]; ?>">
                     <input type="hidden" name="fooditemname" value="<?php echo $row["fooditem"]; ?>">
                     <input type="hidden" name="fooditemprice" value="<?php echo $row["price"]; ?>">
                     <input type="hidden" name="charges" value="<?php echo $row["charges"]; ?>">
                      
                     </div>

                    </div>
                  </div>
            </div>  
          </form>
             
            <?php
            };
          };
            ?>
           
                
              
            </div><!--lunch row-->
          </div><!--tabpane lunch-->

                        
          <!--dinner-->

          <div class="tab-pane fade" id="list-dinner" role="tabpanel" aria-labelledby="list-dinner-list">
            
                     
            <div class="row row-cols-1 row-cols-md-2 g-2"><!--lunch row-->
            <?php
            $sql = "SELECT * FROM menulist WHERE category='dinner' LIMIT 6";
            $dinner = $conn->query($sql);

            if(mysqli_num_rows($dinner) > 0){
                       while($row = mysqli_fetch_assoc($dinner)){

              ?>
            
            <form action="" method="post">
            <div class="col">
                <div class="menu-card card">
                  <div class="d-flex">

                     <div class="flex-shrink-0 p-1">
                     <img src="images/<?php echo $row["image"]; ?>" alt="..." width="80px">
                     </div>

                     <div class="flex-grow-1 ms-2">
                     <h4 class="pt-2 d-flex justify-content-between border-bottom">
                     <span><?php echo $row["fooditem"]; ?></span> 
                     </h4>
                     <small>
                     <p><?php echo $row["description"]; ?></p>
                     </small>
                     </div>

                     <div class="p-2">
                     <h4>$<?php echo $row["price"]; ?></h4>
                     <button class="btn nav-link px-3" type="submit" name="add">
                          <i class="uil uil-shopping-bag"></i>
                     </button>

                     <input type="hidden" name="fooditemimage" value="<?php echo $row["image"]; ?>">
                     <input type="hidden" name="fooditemname" value="<?php echo $row["fooditem"]; ?>">
                     <input type="hidden" name="fooditemprice" value="<?php echo $row["price"]; ?>">
                     <input type="hidden" name="charges" value="<?php echo $row["charges"]; ?>">
                      
                     </div>

                    </div>
                  </div>
            </div>  
          </form>
             
            <?php
            };
          };
            ?>

                     
            </div><!--dinner row-->
          </div><!--tabpane dinner-->

            


          <div class="tab-pane fade" id="list-drinks" role="tabpanel" aria-labelledby="list-drinks-list">
            
            <div class="row row-cols-1 row-cols-md-2 g-2"><!--drinks row-->
            <?php
            $sql = "SELECT * FROM menulist WHERE category='drinks' LIMIT 6";
            $drinks = $conn->query($sql);

            if(mysqli_num_rows($drinks) > 0){
                       while($row = mysqli_fetch_assoc($drinks)){

              ?>
            
            <form action="" method="post">
            <div class="col">
                <div class="menu-card card">
                  <div class="d-flex">

                     <div class="flex-shrink-0 p-1">
                     <img src="images/<?php echo $row["image"]; ?>" alt="..." width="80px">
                     </div>

                     <div class="flex-grow-1 ms-2">
                     <h4 class="pt-2 d-flex justify-content-between border-bottom">
                     <span><?php echo $row["fooditem"]; ?></span> 
                     </h4>
                     <small>
                     <p><?php echo $row["description"]; ?></p>
                     </small>
                     </div>

                     <div class="p-2">
                     <h4>$<?php echo $row["price"]; ?></h4>
                     <button class="btn nav-link px-3" type="submit" name="add">
                          <i class="uil uil-shopping-bag"></i>
                     </button>

                     <input type="hidden" name="fooditemimage" value="<?php echo $row["image"]; ?>">
                     <input type="hidden" name="fooditemname" value="<?php echo $row["fooditem"]; ?>">
                     <input type="hidden" name="fooditemprice" value="<?php echo $row["price"]; ?>">
                     <input type="hidden" name="charges" value="<?php echo $row["charges"]; ?>">
                      
                     </div>

                    </div>
                  </div>
            </div>  
          </form>
             
            <?php
            };
          };
            ?>
         
            </div><!--drinks row-->
          </div><!--tabpane drinks-->
          
        </div><!--tabcontent-->
      </div><!--col-12-->    
    </div><!--row-->
    <button type="button" class="btn nav-link px-4 mt-5 mx-auto">
      view more
    </button>   
  </div><!--container-->
</div><!--menu-->
</section>


<!--our specialty-->


<section class="specialty_section" id="specialtysection">
<div class="specialty">
  <div class="container pt-5 pb-5">
    <div class="row">
      <h3>our specialty</h3>
      <p class="text-center">Hundreds of flavors under one roof</p>  
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4 mt-5">
      
      <div class="col">
        <div class="our-specialty-card card h-100">
          <img src="images/Scottish-Scones-768x1152.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h4 class="text-center">Scottish Scones - $20.00</h4>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="our-specialty-card card h-100">
          <img src="images/bacon-sandwich.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h4 class="text-center">Bacon Sandwich - $45.00</h4>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="our-specialty-card card h-100">
          <img src="images/German-Schnitzel-768x1152.jpg" class="card-img-top" alt="...">
          <div class="card-body">
           <h4 class="text-center">German Schnitzel - $37.00</h4>
          </div>
        </div>
      </div>
    </div>
  </div>  
</div>
</section>


<!-- Gallery -->


<section  class="gallery_section" id="gallerysection">
<div class="gallery">
  <div class="container pt-5 pb-5">
    
    <div class="row">
      <h3>our gallery</h3>
      <p class="text-center">Welcome! May the best food find your appetite.</p>
      <div class="menu-catogeries mx-auto mt-5 p-2">


        <div class="list-group" id="list-tab" role="tablist">

          
          <ul class="nav justify-content-center">
              <li class="nav-item">
                <a class="list-group-item list-group-item-action active" id="list-breakfast-list" 
                data-bs-toggle="list" href="#breakfast-images"
                 role="tab" aria-controls="list-breakfast">Breakfast</a>
              </li>
  
              <li class="nav-item">
                <a class="list-group-item list-group-item-action" id="list-lunch-list" 
                data-bs-toggle="list" href="#lunch-images" 
                role="tab" aria-controls="list-lunch">Lunch</a>
              </li>
  
              <li class="nav-item">
                <a class="list-group-item list-group-item-action" id="list-dinner-list" 
                data-bs-toggle="list" href="#dinner-images" 
                role="tab" aria-controls="list-lunch">Dinner</a>
              </li>
  
              <li class="nav-item">
                <a class="list-group-item list-group-item-action" id="list-drinks-list" 
                data-bs-toggle="list" href="#drinks-images" 
                role="tab" aria-controls="list-drinks">Drinks</a>
              </li>
          </ul>
        </div>

      </div>

     
      <div class="col-12 mt-5">
        <div class="tab-content" id="nav-tabContent">

          <!-- breakfast-->
          <div class="tab-pane fade show active" id="breakfast-images" role="tabpanel" aria-labelledby="list-breakfast-list">
          <div class="row row-cols-1 row-cols-md-3 g-4"><!-- row -->
            
            <?php
            $gallery = "SELECT * FROM gallery WHERE category='breakfast' ";
            $breakfast_images = $conn->query($gallery);
            if(mysqli_num_rows($breakfast_images) > 0){
                       while($row = mysqli_fetch_assoc($breakfast_images)){
            ?>
            <form action="" method="post">

            <div class="col-md-12">
               
               <img src="gallery/<?php echo $row["image"]; ?>"  alt="..." width="420px" height="400px">
               
            </div>

            </form>
            <?php
            };
            };
            ?>

          </div> <!-- row -->
        </div><!--tabpane breakfast-->

         
          <!-- lunch-->
          <div class="tab-pane fade" id="lunch-images" role="tabpanel" aria-labelledby="list-lunch-list">
          <div class="row row-cols-1 row-cols-md-3 g-4"><!-- row -->
            
            <?php
            $gallery = "SELECT * FROM gallery WHERE category='lunch' ";
            $lunch_images = $conn->query($gallery);
            if(mysqli_num_rows($lunch_images) > 0){
                       while($row = mysqli_fetch_assoc($lunch_images)){
            ?>
            <form action="" method="post">

            <div class="col-md-12">
               
               <img src="gallery/<?php echo $row["image"]; ?>"  alt="..." width="420px" height="400px">
               
            </div>

            </form>
            <?php
            };
            };
            ?>

          </div> <!-- row -->
          </div><!--tabpane lunch-->

                        
          <!--dinner-->
          <div class="tab-pane fade" id="dinner-images" role="tabpanel" aria-labelledby="list-dinner-list">      
          <div class="row row-cols-1 row-cols-md-3 g-4"><!-- row -->
            
            <?php
            $gallery = "SELECT * FROM gallery WHERE category='dinner' ";
            $dinner_images = $conn->query($gallery);
            if(mysqli_num_rows($dinner_images) > 0){
                       while($row = mysqli_fetch_assoc($dinner_images)){
            ?>
            <form action="" method="post">

            <div class="col-md-12">
               
               <img src="gallery/<?php echo $row["image"]; ?>"  alt="..." width="420px" height="400px">
               
            </div>

            </form>
            <?php
            };
            };
            ?>

          </div> <!-- row -->
         </div><!--tabpane dinner-->


          <!--drinks-->
          <div class="tab-pane fade" id="drinks-images" role="tabpanel" aria-labelledby="list-drinks-list">
          <div class="row row-cols-1 row-cols-md-3 g-4"><!-- row -->
            
            <?php
            $gallery = "SELECT * FROM gallery WHERE category='drinks' ";
            $drinks_images = $conn->query($gallery);
            if(mysqli_num_rows($drinks_images) > 0){
                       while($row = mysqli_fetch_assoc($drinks_images)){
            ?>
            <form action="" method="post">

            <div class="col-md-12">
               
               <img src="gallery/<?php echo $row["image"]; ?>"  alt="..." width="420px" height="400px">
               
            </div>

            </form>
            <?php
            };
            };
            ?>

          </div> <!-- row -->
         </div><!--tabpane drinks-->
          
        </div><!--tabcontent-->
      </div><!--col-12-->    
    </div><!--row--> 
  </div><!--container-->
</div><!--gallery-->
</section>


<!-- testimonial -->


<section class="testimonial_section" id="testimonialasection">
<div class="testimonial">
  <div class="container pt-5 pb-5">
    <div class="row">
      <h3>testimonial</h3>
      <p class="text-center">Appreciating the skill and dedication behind each dish.</p>
    </div>
      <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <ol class="carousel-indicators pb-5">
          <li data-bs-target="#carouselExampleCaptions" 
          data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></li>
          <li data-bs-target="#carouselExampleCaptions" 
          data-bs-slide-to="1" aria-label="Slide 2"></li>
          <li data-bs-target="#carouselExampleCaptions" 
          data-bs-slide-to="2" aria-label="Slide 3"></li>
        </ol>
  
  
      <div class="container">
  
          <div class="carousel-inner">

            <!-- first slide-->

            <div class="carousel-item active">
              <div class="row">
                <div class="testimonial-content col-12 card mt-5 mb-5">
                  <div class="customer d-flex justify-content-center pt-4">
                    <img src="images/customer-11.jpg" class="img-fluid" 
                    alt="...">
                  </div>
                  <div class="col-10 mx-auto text-center pt-4 pb-4">
                    <h4>zack william</h4>
                    <p>Phenomenal experience. Top notch food, atmosphere, and wait staff.
                       Have been here multiple times, and every time is an amazing experience all around.
                        I always take my out of town guests here, 
                      as the food is always superb. Definitely a lifetime customer!</p>
                  </div>
                </div>
              </div><!--row-->
            </div><!--carousel-item-->
            
            
            <!--second-slide-->
  
            <div class="carousel-item">
              <div class="row">
                <div class="testimonial-content col-md-12 card mt-5 mb-5">
                  <div class="customer d-flex justify-content-center pt-4">
                    <img src="images/customer-22.jpg" class="img-fluid" 
                    alt="...">
                  </div>
                  <div class="col-10 mx-auto text-center pt-4 pb-4">
                    <h4>james thomas</h4>
                    <P>Everything about this restaurant was great. 
                      The place was clean and smelled good. The staff and greeter was very nice. 
                      Our waiter was awesome, the staff also worked as a team in bringing and cleaning up our food. 
                      The food was fresh and awesome. </P>
                  </div>
                </div>
              </div><!--row-->
            </div><!--carousel-item-->
  
  
              <!--third-slide-->
  
              <div class="carousel-item">
                <div class="row">
                  <div class="testimonial-content col-md-12 card mt-5 mb-5">
                    <div class="customer d-flex justify-content-center pt-4">
                      <img src="images/customer-33.jpg" class="img-fluid" 
                      alt="...">
                    </div>
                    <div class="col-10 mx-auto text-center pt-4 pb-4">
                      <h4>helen willie</h4>
                      <P>The food at is exceptional! Very tasty and well 
                        prepared and you can chose among many menu options. 
                        I love the service at the place and the chef is so friendly with the guests and always takes care to offer the best quality! 
                        I highly recommend this place.</P>
                    </div>
                  </div>
                </div><!--row-->
              </div><!--carousel-item-->
  
          </div><!--carousel-inner-->
      </div><!--container-->
    </div><!--carousel-slide-->
   
  </div>
</div>
</section>


<!--reservation-->


<section class="reservation_section" id="reservationsection">
<div class="reservation">
  <div class="container pt-5 pb-5">
    <div class="row">
      <div class="reservation-card col-md-6 mx-auto">
        <div class="card">
          <div class="card-body pt-5 pb-5">
           <h4 class="text-center">Book a table</h4>

           <form id="reservationform" class="row g-3 reservation-form" 
           action="" method="post" 
           enctype="multipart/form-data">


            <div class="col-md-6 pt-3">
            <label for="inputname" class="form-label">
            <p>Name</p>
            </label>
            <input type="text" class="form-control" id="reservation_name" 
            placeholder="NAME*" name="name">
            </div>

            <div class="col-md-6 pt-3">
            <label for="inputname" class="form-label">
            <p>Last Name</p>
            </label>
            <input type="text" class="form-control" id="reservation_lastname" 
            placeholder="NAME*" name="lastname">
            </div>
    
            <div class=" col-md-6 pt-3">
            <label for="inputphone" class="form-label">
            <p>Phone</p>
            </label>
            <input type="text" class="form-control" id="reservation_phone" 
            placeholder="PHONE*" name="phone">
            </div>
               
            <div class="col-md-6 pt-3">
            <label for="inputdate" class="form-label">
            <p>Date</p>
            </label>
            <input type="date" class="form-control" 
            id="reservation_date" name="date">
            </div>
    
            <div class="col-md-6 pt-3">
            <label for="inputtime" class="form-label">
            <p>Time</p>
            </label>
            <input type="time" class="form-control" 
            id="reservation_time" name="time">
            </div>
                
            <div class="col-md-6 mx-auto pt-3">
            <label for="inputpersons" class="form-label">
            <p>persons</p>
            </label>
            <select id="reservation_persons" name="persons" 
            class="form-select" aria-label="Default select example" required>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
            <option value="13">13</option>
            <option value="14">14</option>
            <option value="15">15</option>
            </select>
            </div>
               
                
            <div>
              <button class="btn nav-link mx-auto mt-4" type="submit" name="reserved">
                SUBMIT
              </button>
            </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div><!--container-->
</div><!--reservation-->
</section>


<!-- contact us -->


<section class="contact_section" id="contactsection">
<div class="contactus">
  <div class="container pt-5 pb-5">
    <div class="row">
    <h3>Contact Us</h3>
    <div class="col-lg-6 pt-5 text-center align-self-center">
        <div class="contact-form card">
          <div class="card-body pt-5 pb-5">
          
       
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


          </div>
        </div>
    </div> 
      
      <div class="col-lg-6 pt-5">
        <div class="contact-form card">
          <div class="card-body pt-5 pb-5">
           <form id="contactform" class="row g-3 menu-items-form"  action="" method="post" 
             enctype="multipart/form-data">

             <div class="col-md-6 pt-3">
             <label class="form-label">
             <p>Name</p>
             </label>
             <input type="text" class="form-control" name="contactname" 
             id="name" placeholder="Your name*" required>
             </div>

             <div class="col-md-6 pt-3">
             <label class="form-label">
             <p>Email</p>
             </label>
             <input type="text" class="form-control" name="contactemail" 
             id="email" placeholder="Your email*" required>
             </div>
             
             <div class="col-md-12 pt-3">
             <label class="form-label">
             <p>Message</p>
             </label>
             <textarea id="message" class="form-control" 
             name="contactmessage" rows="5" required></textarea>
             </div>

             <div>
              <button class="btn nav-link mx-auto mt-4" id="send"
              type="submit" name="send">
                 send
              </button>
            </div>

            </form>
          </div>
        </div>
      </div>  
      
      <div class="col-lg-12 pt-5">  
          <div class="map">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2959.649258303175!2d-79.25059722416155!3d42.11498205055014!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89d2a928883fffff%3A0x3d70ac9c6eaf2cca!2s180%20Fluvanna%20Ave%2C%20Jamestown%2C%20NY%2014701%2C%20USA!5e0!3m2!1sen!2s!4v1697649573960!5m2!1sen!2s" 
            width="1300" height="450"  allowfullscreen="" loading="lazy"></iframe>
          </div>
      </div> 

    </div>
  </div>
</div>
</section>


<!--footer-->


<div class="footer" id="footersec">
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
