<?php
require("header.php");
?>

<!-- Hero Section Start -->
        <div class="hero-section section">

            <!-- Hero Slider Start -->
            <div class="hero-slider hero-slider-one fix">
    
                <!-- Hero Item Start -->
                <div class="hero-item" style="background-image: url(assets/images/hero/hero-1.jpg)">
    
                    <!-- Hero Content -->
                    <div class="hero-content">
    
                        <h1>Welocme<br>BabyCareLK</h1>
    
                    </div>
    
                </div><!-- Hero Item End -->
    
            </div><!-- Hero Slider End -->
    
        </div><!-- Hero Section End -->

            <!-- Product Section Start -->
    <div class="product-section section section-padding">
        <div class="container">

            <div class="row">
                <div class="section-title text-center col mb-30">
                    <h1>Latest PRODUCTS</h1>
                    <p>All Latest product find here</p>
                </div>
            </div>

            <div class="row mbn-40">

            <?php
			$get_product=get_product($con,4);
			foreach($get_product as $list){
			?>

                <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-40">

                    <div class="product-item">
                        <div class="product-inner">

                            <div class="image">
                                <a href="product.php?id=<?php echo $list['id']?>">
                                            <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$list['image']?>" alt="product images">
                                </a>

                                <div class="image-overlay">
                                    <div class="action-buttons">
                                        <button><a href="javascript:void(0)" onclick="wishlist_manage('<?php echo $list['id']?>','add')">add to wishlist</a></button>
                                        
                                    </div>
                                </div>

                            </div>

                            <div class="content">

                                <div class="content-left">

                                    <h4 class="title"><a href="product.php?id=<?php echo $list['id']?>"><?php echo $list['name']?></a></h4>

                                    <div class="ratting">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-half-o"></i>
                                        <i class="fa fa-star-o"></i>
                                    </div>

                                    <h5 class="size">Size: <span>S</span><span>M</span><span>L</span><span>XL</span></h5>
                                    <h5 class="color">Color: <span style="background-color: #ffb2b0"></span><span style="background-color: #0271bc"></span><span style="background-color: #efc87c"></span><span style="background-color: #00c183"></span></h5>

                                </div>

                                <div class="content-right"> 
                                    <span class="price"><?php echo "Rs.".$list['price']?></span>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>

            <?php } ?>

            </div>

        </div>
    </div><!-- Product Section End -->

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
require("footer.php");
?>