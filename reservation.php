<?php
@include 'config.php';
?>

<?php
if(isset($_POST['reserved'])){
  $name = $_POST['name'];
  $lastname = $_POST['lastname'];
  $phone = $_POST['phone'];
  $date= $_POST['date'];
  $time = $_POST['time'];
  $persons = $_POST['persons'];
   

     $insert_query = mysqli_query($conn, "INSERT INTO reservations (name, lastname, phone, date, time, persons) 
     VALUES ('$name', '$lastname', '$phone', '$date', '$time', '$persons')") 
     or die('failed');

     if($insert_query){
        echo '<div class="alert alert-dismissible fade show" role="alert">
        <h4>Your reservation is confirmed.</h4>
        <button type="button" class="btn nav-link 
        position-absolute top-50 end-0 translate-middle" 
        data-bs-dismiss="alert" aria-label="Close">
        <i class="uil uil-times"></i>
        </button>
        </div>';
     }
} 