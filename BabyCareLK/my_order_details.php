<?php
require('header.php');
if(!isset($_SESSION['USER_LOGIN'])){
	?>
	<script>
	window.location.href='index.php';
	</script>
	<?php
}

$order_id=get_safe_value($con,$_GET['id']);

?>
    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url(assets/images/hero/hero-1.jpg)">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>My Order Details</h1>

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->


    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">

            <form action="#" method="post">				
                <div class="row mbn-40">
                    <div class="col-12 mb-40">
                        <div class="cart-table table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th class="pro-thumbnail">Name</th>
                                        <th class="pro-title">Product Image</th>
                                        <th class="pro-quantity">Quantity</th>
                                        <th class="pro-subtotal">Price</th>
                                        <th class="pro-remove">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
										<?php
                                        $uid=$_SESSION['USER_ID'];
                                        $res=mysqli_query($con,"select distinct(order_detail.id) ,order_detail.*,product.name,product.image from order_detail,product ,`order` where order_detail.order_id='$order_id' and `order`.user_id='$uid' and order_detail.product_id=product.id");
                                        $total_price=0;
                                        while($row=mysqli_fetch_assoc($res)){
                                        $total_price=$total_price+($row['qty']*$row['price']);
                                        ?>
                                    <tr>
                                        <td class="pro-title"><a ><?php echo $row['name']?></a></td>
                                        <td class="pro-thumbnail"><a><img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$row['image']?>" alt="" /></a></td>
                                        <td class="pro-quantity"><?php echo $row['qty']?></td>
                                        <td class="pro-price"><?php echo $row['price']?></td>
                                        <td class="pro-subtotal"><?php echo $row['qty']*$row['price']?></td>
                                    </tr>
                                    <?php }  ?>

                                    <tr>
										<td colspan="3"></td>
										<td class="product-name">Total Price</td>
										<td class="pro-subtotal"><?php echo $total_price?></td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div><!-- Page Section End -->



   <?php
   require('footer.php');
   ?>