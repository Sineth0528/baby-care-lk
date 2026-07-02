<?php
require('connection.inc.php');
require('functions.inc.php');
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $comment=$_POST['message'];
    $added_on=date('Y-m-d h:i:s');

    $sql= "INSERT INTO contact_us(name,email,mobile,comments,added_on) values('$name','$email','$mobile','$comment','$added_on')";

    if (mysqli_query($con, $sql)){
        echo "<script> alert('Thank you for your responed!');
        window.location.href='contact.php'; 
        </script>";    
    }
    else{
        echo "Error: " . $sql .  mysqli_error($con);
    }
}

?>