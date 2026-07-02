<?php

	$firstname = $_POST['firstname'];
	$lastname = $_POST['lastname'];
	$tp = $_POST['tp'];
	$address = $_POST['address'];
	$email = $_POST['email'];
	$password = $_POST['password'];
	

	//DATABASE CONNECTION
	$con = new mysqli('localhost','root','','babycarelk');

	if($con->connect_error){
		die('Connection Faild :' .$conn->connect_error);
	}else{
		$stmt = $con->prepare("insert into users(firstname,lastname,tp,address,email,password) values(?,?,?,?,?,?)");
		$stmt->bind_param("ssisss",$firstname,$lastname,$tp,$address,$email,$password);
		$stmt->execute();
		echo "Signup Successfully....";
		Header("Location:index.html?user=new_user");
		exit();
		$stmt->close();
		$con->close();
		
	}

?>

