<?php
@include 'config.php';
?>

<?php
if(isset($_POST['send'])){
  $contactname = $_POST['contactname'];
  $contactemail = $_POST['contactemail'];
  $contactmessage = $_POST['contactmessage'];
 

     $insert_query = mysqli_query($conn, "INSERT INTO messages (name, email, message) 
     VALUES ('$contactname', '$contactemail', '$contactmessage')") 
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