<?php
require('connection.inc.php');
require('functions.inc.php');

echo '<b>Transaction In Process, Please do not reload</b>';
$pay_id=$_POST['mihpayid'];
$status="Fail";
$txnid=$_POST["txnid"];

mysqli_query($con,"update `order` set payment_status='$status', mihpayid='$pay_id' where txnid='$txnid'");	
?>
<script>
    alert("Payment Faild! Try Agian!");
	window.location.href='index.php';
</script>