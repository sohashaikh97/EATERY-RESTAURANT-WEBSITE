<?php
@include 'config.php';
?>

<?php
if(isset($_POST['submit_details'])){
  $productimage = $_FILES['productimage']['name'];
  $productimage_tmp_name = $_FILES['productimage']['tmp_name'];
  $productimage_folder = 'images/'.$productimage;
  $productname = $_POST['productname'];
  $productprice = $_POST['productprice'];
  $productcategory = $_POST['productcategory'];
  $productdescription = $_POST['productdescription'];
   

     $insert_query = mysqli_query($conn, "INSERT INTO menulist (image, fooditem, price, category, description) 
     VALUES ('$productimage', '$productname', '$productprice', '$productcategory', '$productdescription')") 
     or die('failed');
      
     if($insert_query){
      move_uploaded_file( $productimage_tmp_name,  $productimage_folder);
     }
} 

if(isset($_POST['upload_image'])){
  $productimage = $_FILES['productimage']['name'];
  $productimage_tmp_name = $_FILES['productimage']['tmp_name'];
  $productimage_folder = 'gallery/'.$productimage;
  $imagecategory = $_POST['imagecategory'];


  $insert_query = mysqli_query($conn, "INSERT INTO gallery (image,category) 
     VALUES ('$productimage','$imagecategory')") 
     or die('failed');
      
     if($insert_query){
      move_uploaded_file( $productimage_tmp_name,  $productimage_folder);
     }
}

?>
