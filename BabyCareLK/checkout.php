<?php
require('header.php');
require('controllerUserData.php');

if(!isset($_SESSION['cart']) || count($_SESSION['cart'])==0){
	?>
	<script>
		window.location.href='index.php';
	</script>
	<?php
}

$cart_total=0;

if(isset($_POST['submit'])){
	$address=get_safe_value($con,$_POST['address']);
	$city=get_safe_value($con,$_POST['city']);
	$pincode=get_safe_value($con,$_POST['pincode']);
	$payment_type=get_safe_value($con,$_POST['payment_type']);
	$user_id=$_SESSION['USER_ID'];
	foreach($_SESSION['cart'] as $key=>$val){
		$productArr=get_product($con,'','',$key);
		$price=$productArr[0]['price'];
		$qty=$val['qty'];
		$cart_total=$cart_total+($price*$qty);

		//adding shipping tax
		if($cart_total<1000){
			$cart_total=350+$cart_total;
		}
		
	}
	$total_price=$cart_total;
	$payment_status='pending';
	if($payment_type=='cod'){
		$payment_status='success';
	}
	$order_status='1';
	$added_on=date('Y-m-d h:i:s');
	
	$txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
		
	
	mysqli_query($con,"insert into `order`(user_id,address,city,pincode,payment_type,payment_status,order_status,added_on,total_price,txnid) values('$user_id','$address','$city','$pincode','$payment_type','$payment_status','$order_status','$added_on','$total_price','$txnid')");
	
	$order_id=mysqli_insert_id($con);
	
	foreach($_SESSION['cart'] as $key=>$val){
		$productArr=get_product($con,'','',$key);
		$price=$productArr[0]['price'];
		$qty=$val['qty'];
		
		mysqli_query($con,"insert into `order_detail`(order_id,product_id,qty,price) values('$order_id','$key','$qty','$price')");
	}
	
	unset($_SESSION['cart']);
	
	if($payment_type=='payu'){
		$MERCHANT_KEY = ""; 
		$SALT = "";
		$hash_string = '';
		$PAYU_BASE_URL = "https://test.payu.in";
		$action = '';
		$posted = array();
		if(!empty($_POST)) {
		  foreach($_POST as $key => $value) {    
			$posted[$key] = $value; 
		  }
		}
		
		$userArr=mysqli_fetch_assoc(mysqli_query($con,"select * from users where id='$user_id'"));
		
		$formError = 0;
		$posted['txnid']=$txnid;
		$posted['amount']=$total_price;
		$posted['firstname']=$userArr['name'];
		$posted['email']=$userArr['email'];
		$posted['phone']=$userArr['mobile'];
		$posted['productinfo']="productinfo";
		$posted['key']=$MERCHANT_KEY ;
		$hash = '';
		$hashSequence = "key|txnid|amount|productinfo|firstname|email|udf1|udf2|udf3|udf4|udf5|udf6|udf7|udf8|udf9|udf10";
		if(empty($posted['hash']) && sizeof($posted) > 0) {
		  if(
				  empty($posted['key'])
				  || empty($posted['txnid'])
				  || empty($posted['amount'])
				  || empty($posted['firstname'])
				  || empty($posted['email'])
				  || empty($posted['phone'])
				  || empty($posted['productinfo'])
				 
		  ) {
			$formError = 1;
		  } else {    
			$hashVarsSeq = explode('|', $hashSequence);
			foreach($hashVarsSeq as $hash_var) {
			  $hash_string .= isset($posted[$hash_var]) ? $posted[$hash_var] : '';
			  $hash_string .= '|';
			}
			$hash_string .= $SALT;
			$hash = strtolower(hash('sha512', $hash_string));
			$action = $PAYU_BASE_URL . '/_payment';
		  }
		} elseif(!empty($posted['hash'])) {
		  $hash = $posted['hash'];
		  $action = $PAYU_BASE_URL . '/_payment';
		}


		$formHtml ='<form method="post" name="payuForm" id="payuForm" action="'.$action.'"><input type="hidden" name="key" value="'.$MERCHANT_KEY.'" /><input type="hidden" name="hash" value="'.$hash.'"/><input type="hidden" name="txnid" value="'.$posted['txnid'].'" /><input name="amount" type="hidden" value="'.$posted['amount'].'" /><input type="hidden" name="firstname" id="firstname" value="'.$posted['firstname'].'" /><input type="hidden" name="email" id="email" value="'.$posted['email'].'" /><input type="hidden" name="phone" value="'.$posted['phone'].'" /><textarea name="productinfo" style="display:none;">'.$posted['productinfo'].'</textarea><input type="hidden" name="surl" value="http://127.0.0.1/BabyCareLK/payment_complete.php" /><input type="hidden" name="furl" value="http://127.0.0.1/BabyCareLK/payment_fail.php"/><input type="submit" style="display:none;"/></form>';
		echo $formHtml;
		echo '<script>document.getElementById("payuForm").submit();</script>';
	}else{	

		?>
		<script>
			window.location.href='thank_you.php';
		</script>
		<?php
	}	
	
}
?>

    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url(assets/images/hero/hero-1.jpg)">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Checkout</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="checkout.php">Checkout</a></li>
                    </ul>

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">

			<!-- Checkout Form s-->
			<form action="#" class="checkout-form" method="post">
			   <div class="row row-50 mbn-40">

				   <div class="col-lg-7">

					   <!-- Billing Address -->
					   <div id="billing-form" class="mb-20">
						   <h4 class="checkout-title">Billing Address</h4>

						   <div class="row">


							   <div class="col-12 mb-5">
								   <label>Address*</label>
								   <input type="text" name="address" placeholder="No., Street Line1, Street Line2" required>
							   </div>

							
							   <div class="col-md-6 col-12 mb-5">
								   <label>Town/City*</label>
								   <input type="text" name ="city" placeholder="Town/City" required>
							   </div>


							   <div class="col-md-6 col-12 mb-5">
								   <label>Zip Code*</label>
								   <input type="text" name="pincode" placeholder="Zip Code" required>
							   </div>

						   </div>

					   </div>

				   </div>

				   <div class="col-lg-5">
					   <div class="row">

						   <!-- Cart Total -->
						   <div class="col-12 mb-40">

							   <h4 class="checkout-title">Cart Total</h4>
							   
							   <div class="checkout-cart-total">
							   <h4>Product <span>Total</span></h4>
<?php
	$cart_total=0;
	foreach($_SESSION['cart'] as $key=>$val){
	$productArr=get_product($con,'','',$key);
	$pname=$productArr[0]['name'];
	$mrp=$productArr[0]['mrp'];
	$price=$productArr[0]['price'];
	$image=$productArr[0]['image'];
	$qty=$val['qty'];
	$cart_total=$cart_total+($price*$qty);
?>
								<div class="single-item">
                                    <div class="single-item__content">
										<ul>
                                        
										<li><?php echo $pname?>
                                        <span class="price">Rs.<?php echo number_format($price*$qty)?></span></li>
								</ul>
                                    </div>
                                </div>
								<?php } ?>
								<div class="ordre-details__total">
								<h4>Shipping Fee
                                <span class="price"><?php 
								if($cart_total<1000){
									$cart_total=350+$cart_total;?>
									Rs. 350 <?php
								}else{
									?> Free<?php
								}?> </h4>
								
								
                                <h4>Order total
                                <span class="price">Rs. <?php echo number_format($cart_total)?>.00</span></h4>
                            </div>
                            </div>
                            	
							   
							   
						   </div>

						   <!-- Payment Method -->
						   <div class="col-12 mb-40">

							<h4 class="checkout-title">Payment Method</h4>

							<div class="checkout-payment-method">


								<div class="single-method">
									<input type="radio" id="payment_cash" name="payment_type" value="cod" required>
									<label for="payment_cash">Cash on Delivery</label>
									
								</div>

								<div class="single-method">
									<input type="radio" id="payment_paypal" name="payment_type" value="payu" required>
									<label for="payment_paypal">Payu</label>
									
								</div>

							</div>
							<button class="place-order" type="submit" name="submit">Place order</button>

							</div>

					   </div>
				   </div>

			   </div>
			</form>
       
        </div>
    </div><!-- Page Section End -->

    <?php
require('footer.php');
?>