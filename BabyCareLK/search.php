<?php
require("header.php");
$str=mysqli_real_escape_string($con,$_GET['str']);
if($str!=''){
	$get_product=get_product($con,'','','',$str);
}else{
	?>
	<script>
	window.location.href='index.php';
	</script>
	<?php
}
?>

    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url(assets/images/hero/hero-1.jpg)">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Your Serach</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a>Your Serach<?php echo $str?></a></li> 
                        <li><a href="#"><?php echo $str?></a></li>                        
                    </ul>

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">
        <?php if(count($get_product)>0){?>
            <div class="row">

                <div class="col-12">
                    <!-- <div class="product-show">
                        <h4>Show:</h4>
                        <select class="nice-select">
                            <option>8</option>
                            <option>12</option>
                            <option>16</option>
                            <option>20</option>
                        </select>
                    </div> -->
                    <div class="product-short">
                        <h4>Short by:</h4>
                        <select class="nice-select">
                            <option value="">Default softing</option>
                            <option value="price_low" <?php echo $price_low_selected?>>Sort by price low to hight</option>
                            <option value="price_high" <?php echo $price_high_selected?>>Sort by price high to low</option>
                            <option value="new" <?php echo $new_selected?>>Sort by new first</option>
							<option value="old" <?php echo $old_selected?>>Sort by old first</option>
                        </select>
                    </div>
                </div>

                <?php
				foreach($get_product as $list){
				?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-40">

                    <div class="product-item">
                        <div class="product-inner">

                            <div class="image">
                                
                                            <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$list['image']?>" alt="product images">
                                

                                <div class="image-overlay">
                                    <div class="action-buttons">
                                        <button>add to wishlist</button>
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
                 <?php }?>

                <!-- <div class="col-12">
                    <ul class="page-pagination">
                        <li><a href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="active"><a href="#">1</a></li>
                        <li><a href="#">2</a></li>
                        <li><a href="#">3</a></li>
                        <li><a href="#">4</a></li>
                        <li><a href="#"><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </div> -->

            </div>

            <?php } else { ?>
                <div class="page-section section section-padding">
                    <div class="container">
                        <div class="row">

                        <div class="col-lg-6 col-md-8 col-12 mx-auto">
                                <div class="error-404">
                                    <h1>404</h1>
                                    <h2>OPPS! PAGE NOT BE FOUND</h2>
                                    <p>Sorry but the page you are looking for does not exist, have been removed, name changed or is temporarity unavailable.</p>
                                    <a href="index.php" class="back-btn">Back to home page</a>
                                </div>
                        </div>

                        </div>
                    </div>
                    </div>
			<?php } ?>

        </div>
    </div><!-- Page Section End -->



    <?php
require("footer.php");
?>
