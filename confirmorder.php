<?php

if(isset($_POST['confirm_order'])){

    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $contact = $_POST['contactnumber'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $payment = $_POST['payment'];
    $total =  $_POST['total'];

    $order = mysqli_query($conn, "SELECT * FROM cart");
    if(mysqli_num_rows($order)  > 0){
    while($row= mysqli_fetch_assoc($order)){
        $fooditem_name[] = $row['fooditem'] .' ('. $row['quantity'] .' )';

    };
    };
    $all_products = implode(', ',$fooditem_name);
    $insertintoorder = 
    mysqli_query($conn, "INSERT INTO orders (name, lastname, contact, email, address, 
    payment, products, total) VALUES ('$name','$lastname','$contact',
    '$email','$address','$payment','$all_products','$total') ");

   if($insertintoorder){
    echo '<div class="alert alert-dismissible fade show" role="alert">
    <h4>Your order is confirmed.</h4>
    <button type="button" class="btn nav-link 
    position-absolute top-50 end-0 translate-middle" 
    data-bs-dismiss="alert" aria-label="Close">
    <i class="uil uil-times"></i>
    </button>
    </div>';
 }

}

?>