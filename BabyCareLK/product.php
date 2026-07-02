<?php 
require('header.php');
if(isset($_GET['id'])){
	$product_id=mysqli_real_escape_string($con,$_GET['id']);
	if($product_id>0){
		$get_product=get_product($con,'','',$product_id);
	}else{
		?>
		<script>
		window.location.href='index.php';
		</script>
		<?php
	}
}else{
	?>
	<script>
	window.location.href='index.php';
	</script>
	<?php
}
?>

    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">
            <div class="row row-30 mbn-50">

                <div class="col-12">
                    <div class="row row-20 mb-10">

                        <div class="col-lg-6 col-12 mb-40">

                            <div class="pro-large-img mb-10 fix easyzoom easyzoom--overlay easyzoom--with-thumbnails">
                                <a href="<?php echo PRODUCT_IMAGE_SITE_PATH.$get_product['0']['image']?>">
                                    <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$get_product['0']['image']?>" alt=""/>
                                </a>
                            </div>
                            <!-- Single Product Thumbnail Slider -->
                            <ul id="pro-thumb-img" class="pro-thumb-img">
                                <li><a href="assets/images/product/product-zoom-1.jpg" data-standard="assets/images/product/product-big-1.jpg"><img src="assets/images/product/product-1.jpg" alt="" /></a></li>
                                <li><a href="assets/images/product/product-zoom-2.jpg" data-standard="assets/images/product/product-big-2.jpg"><img src="assets/images/product/product-2.jpg" alt="" /></a></li>
                                <li><a href="assets/images/product/product-zoom-3.jpg" data-standard="assets/images/product/product-big-3.jpg"><img src="assets/images/product/product-3.jpg" alt="" /></a></li>
                                <li><a href="assets/images/product/product-zoom-4.jpg" data-standard="assets/images/product/product-big-4.jpg"><img src="assets/images/product/product-4.jpg" alt="" /></a></li>
                                <li><a href="assets/images/product/product-zoom-5.jpg" data-standard="assets/images/product/product-big-5.jpg"><img src="assets/images/product/product-5.jpg" alt="" /></a></li>
                            </ul>
                        </div>

                        <div class="col-lg-6 col-12 mb-40">
                            <div class="single-product-content">

                                <div class="head">
                                    <div class="head-left">

                                        <h3 class="title"><?php echo $get_product['0']['name']?></h3>

                                        <div class="ratting">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        </div>

                                    </div>

                                    <div class="head-right">
                                        <span class="price"><?php echo "Rs.".$get_product['0']['price']?></span>
                                    </div>
                                </div>

                                <div class="description">
                                    <p><?php echo $get_product['0']['short_desc']?></p>
                                </div>

                                <?php
										$productSoldQtyByProductId=productSoldQtyByProductId($con,$get_product['0']['id']);
										
										$pending_qty=$get_product['0']['qty']-$productSoldQtyByProductId;
										
										$cart_show='yes';
										if($get_product['0']['qty']>$productSoldQtyByProductId){
											$stock='In Stock';			
										}else{
											$stock='Not in Stock';
											$cart_show='';
										}
										?>

                                <span class="availability">Availability: <span><?php echo $stock?></span></span>

                                <div class="quantity-colors">

                                    <div class="quantity">
                                    <?php
										if($cart_show!=''){
										?>
                                        <h5>Quantity:</h5>
                                        <?php
											for($i=1;$i<=$pending_qty;$i++){ ?>
                                        <div><select id="qty">
											<?php
											for($i=1;$i<=$pending_qty;$i++){
												echo "<option>$i</option>";
                                                
											}
											?>
										</select>
                                        <?php } ?>
                                    </div>
                                    <?php } ?>
                                    </div>                            

                                    <!-- <div class="colors">
                                        <h5>Color:</h5>
                                        <div class="color-options">
                                            <button style="background-color: #ff502e"></button>
                                            <button style="background-color: #fff600"></button>
                                            <button style="background-color: #1b2436"></button>
                                        </div>
                                    </div>                             -->

                                </div>

                                <div class="actions">
                                <?php
								if($cart_show!=''){
								?>
                                    <button><a href="javascript:void(0)" onclick="manage_cart('<?php echo $get_product['0']['id']?>','add')"><i class="ti-shopping-cart"></i><span>ADD TO CART</span></a></button>
                                <?php } ?>
                                <button class="box" data-tooltip="Wishlist"><a href="javascript:void(0)" onclick="wishlist_manage('<?php echo $list['id']?>','add')"><i class="ti-heart"></i></a></button>

                                </div>

                                <!-- <div class="tags">

                                    <h5>Tags:</h5>
                                    <a href="#">Electronic</a>
                                    <a href="#">Smartphone</a>
                                    <a href="#">Phone</a>
                                    <a href="#">Charger</a>
                                    <a href="#">Powerbank</a>

                                </div> -->

                                <!-- <div class="share">

                                    <h5>Share: </h5>
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-instagram"></i></a>
                                    <a href="#"><i class="fa fa-google-plus"></i></a>

                                </div> -->

                            </div>
                        </div>

                    </div>

                    <div class="row mb-50">
                        <!-- Nav tabs -->
                        <div class="col-12">
                            <ul class="pro-info-tab-list section nav">
                                <li><a class="active" href="#more-info" data-toggle="tab">More info</a></li>
                                <li><a href="#data-sheet" data-toggle="tab">Data sheet</a></li>
                                <li><a href="#reviews" data-toggle="tab">Reviews</a></li>
                            </ul>
                        </div>
                        <!-- Tab panes -->
                        <div class="tab-content col-12">
                            <div class="pro-info-tab tab-pane active" id="more-info">
                                <p><?php echo $get_product['0']['description']?></p>
                            </div>
                            <div class="pro-info-tab tab-pane" id="data-sheet">
                                <table class="table-data-sheet">
                                    <tbody>
                                        <tr class="odd">
                                            <td>Compositions</td>
                                            <td>Cotton</td>
                                        </tr>
                                        <tr class="even">
                                            <td>Styles</td>
                                            <td>Casual</td>
                                        </tr>
                                        <tr class="odd">
                                            <td>Properties</td>
                                            <td>Short Sleeve</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="pro-info-tab tab-pane" id="reviews">
                                <a href="#">Be the first to write your review!</a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div><!-- Page Section End -->
    

<?php 
require('footer.php');
?>