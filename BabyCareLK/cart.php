<?php
require('header.php');
require_once('controllerUserData.php');
?>

    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url(assets/images/hero/hero-1.jpg)">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Cart</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="cart.php">Cart</a></li>
                    </ul>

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
                                        <th class="pro-thumbnail">Image</th>
                                        <th class="pro-title">Product</th>
                                        <th class="pro-price">Price</th>
                                        <th class="pro-quantity">Quantity</th>
                                        <th class="pro-subtotal">Total</th>
                                        <th class="pro-remove">Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                        <?php
                            if(isset($_SESSION['cart'])){
                            foreach($_SESSION['cart'] as $key=>$val){
                            $productArr=get_product($con,'','',$key);
                            $pname=$productArr[0]['name'];
                            $mrp=$productArr[0]['mrp'];
                            $price=$productArr[0]['price'];
                            $image=$productArr[0]['image'];
                            $qty=$val['qty'];
                            ?>
                                    <tr>
                                        <td class="pro-thumbnail"><a href="#"><img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$image?>" alt="" /></a></td>
                                        <td class="pro-title"><a href="#"><?php echo $pname?></a></td>
                                        <td class="pro-price"><span class="amount"><?php echo $price?></span></td>
                                        <td class="pro-quantity"><div class="pro-qty"><input type="number" id="<?php echo $key?>qty" value="<?php echo $qty?>" /></div></td>
                                        <td class="pro-subtotal"><?php echo $total=$qty*$price?></td>
                                        <td class="pro-remove"><a href="javascript:void(0)" onclick="manage_cart('<?php echo $key?>','remove')"><i class="icon-trash icons">×</a></td>
                                    </tr>
                                    <?php } } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-7 col-12 mb-40">
                        <div class="cart-buttons mb-30">
                        <!-- update cart -->
                        <input type="submit" value="Update Cart" href="javascript:void(0)" onclick="manage_cart('<?php echo $key?>','update')" /> 
                        <!-- end update cart -->
                         <a href="index.php">Continue Shopping</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-7 col-12 mb-40">
                        <div class="cart-total fix">
                                
                            <div class="cart-buttons mb-30">
                            <input type="submit" name="checkoutpage" value="Proceed to Checkout">
                            </div>
                            
                            
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div><!-- Page Section End -->

    <!-- Feature Section Start -->
    <div class="feature-section section section-padding pt-0">
            <div class="container">
                <div class="feature-wrap row row-10 mbn-20">
    
                    <div class="col-lg-4 col-md-6 col-12 mb-20">
                        <div class="feature-item-2 text-center bg-theme-two" style="background-image: url(assets/images/feature/feature-1-bg.png)">
    
                            <div class="icon"><img src="assets/images/feature/feature-1.png" alt=""></div>
                            <div class="content">
                                <h3>Free Shipping</h3>
                                <p>Start from Rs.1000</p>
                            </div>
    
                        </div>
                    </div>
    
                    <div class="col-lg-4 col-md-6 col-12 mb-20">
                        <div class="feature-item-2 text-center bg-theme-two" style="background-image: url(assets/images/feature/feature-2-bg.png)">
    
                            <div class="icon"><img src="assets/images/feature/feature-2.png" alt=""></div>
                            <div class="content">
                                <h3>Money Back Guarantee</h3>
                                <p>Back within 25 days</p>
                            </div>
    
                        </div>
                    </div>
    
                    <div class="col-lg-4 col-md-6 col-12 mb-20">
                        <div class="feature-item-2 text-center bg-theme-two" style="background-image: url(assets/images/feature/feature-3-bg.png)">
    
                            <div class="icon"><img src="assets/images/feature/feature-3.png" alt=""></div>
                            <div class="content">
                                <h3>Secure Payment</h3>
                                <p>Payment Security</p>
                            </div>
    
                        </div>
                    </div>
    
                </div>
            </div>
        </div><!-- Feature Section End -->


   <?php
   require('footer.php');
   ?>