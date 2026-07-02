<?php
require('connection.inc.php');
require('functions.inc.php');
require('add_to_cart.inc.php');
$cat_res=mysqli_query($con,"select * from categories where status=1 order by categories asc");
$cat_arr=array();
while($row=mysqli_fetch_assoc($cat_res)){
	$cat_arr[]=$row;	
}

$obj=new add_to_cart();
$totalProduct=$obj->totalProduct();

if(isset($_SESSION['USER_LOGIN'])){
	$uid=$_SESSION['USER_ID'];
	
	if(isset($_GET['wishlist_id'])){
		$wid=get_safe_value($con,$_GET['wishlist_id']);
		mysqli_query($con,"delete from wishlist where id='$wid' and user_id='$uid'");
	}

	$wishlist_count=mysqli_num_rows(mysqli_query($con,"select product.name,product.image,product.price,product.mrp,wishlist.id from product,wishlist where wishlist.product_id=product.id and wishlist.user_id='$uid'"));
}

?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Baby Care LK</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    
    <!-- CSS
	============================================ -->
   
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    
    <!-- Icon Font CSS -->
    <link rel="stylesheet" href="assets/css/icon-font.min.css">
    
    <!-- Plugins CSS -->
    <link rel="stylesheet" href="assets/css/plugins.css">
    
    <!-- Helper CSS -->
    <link rel="stylesheet" href="assets/css/helper.css">
    
    <!-- Main Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Modernizer JS -->
    <script src="assets/js/vendor/modernizr-3.7.1.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>

    <div class="main-wrapper">

        <!-- Header Section Start -->
        <div class="header-section section">
    
            <!-- Header Top Start -->
            <div class="header-top header-top-one bg-theme-two">
                <div class="container-fluid">
                    <div class="row align-items-center justify-content-center">
    
                        <div class="col mt-10 mb-10 d-none d-md-flex">
                            <!-- Header Top Left Start -->
                            <div class="header-top-left">
                                <p>Welcome to BabyCareLK</p>
                                <p>Hotline: <a href="tel:0662255431">066-2255431</a></p>
                            </div><!-- Header Top Left End -->
                        </div>
    
                        <div class="col mt-10 mb-10">
                            <!-- Header Shop Links Start -->
                            <div class="header-top-right">
    
                                <?php if(!isset($_SESSION['USER_LOGIN'])){ ?>
                                <p><a href="register.php">Register</a>
                                <a href="login.php">Login</a></p>
                                    </button>  

                                    <?php } else { ?>
                                         <p><a href="my-account.php">My Account</a>
                                            <a href="logout-user.php">Logout</a></p>
                                    </button> 
                                <?php } ?> 
                            </div><!-- Header Shop Links End -->
                        </div>
    
                    </div>
                </div>
            </div><!-- Header Top End -->

            <!-- Header Bottom Start -->
        <div class="header-bottom header-bottom-one header-sticky">
            <div class="container-fluid">
                <div class="row menu-center align-items-center justify-content-between">

                    <div class="col mt-15 mb-15">
                        <!-- Logo Start -->
                        <!-- <div class="header-logo">
                            <a href="index.html">
                                <img src="assets/images/logo.png" alt="Jadusona">
                            </a>
                        </div> -->
                        <!-- Logo End -->
                    </div>

                    <div class="col order-2 order-lg-3">
                        <!-- Header Advance Search Start -->
                        <div class="header-shop-links">

                            <div class="header-search">
                                <button class="search-toggle"><img src="assets/images/icons/search.png" alt="Search Toggle"><img class="toggle-close" src="assets/images/icons/close.png" alt="Search Toggle"></button>
                                
                                <div class="header-search-wrap">
                                    <form action="search.php" method="get">
                                        <input type="text" placeholder="Type and hit enter" name="str">
                                        <button><img src="assets/images/icons/search.png" alt="Search"></button>
                                    </form>
                                </div>
                            </div>
                            <?php
								if(isset($_SESSION['USER_ID'])){
								?>
                            <div class="header-wishlist">
                                <a href="wishlist.php"><img src="assets/images/icons/wishlist.png" alt="Wishlist"><span class="htc__wishlist"><?php echo $wishlist_count?></span> </a>
                            </div>
                            <?php } ?>
                            <div class="header-mini-cart">
                                <a href="cart.php"><img src="assets/images/icons/cart.png" alt="Cart"><span class="htc__qua"><?php echo $totalProduct?></span> </a>
                            </div>

                        </div><!-- Header Advance Search End -->
                    </div>

                    <div class="col order-3 order-lg-2">
                        <div class="main-menu">
                            <nav>
                                <ul>
                                    <li><a href="index.php">HOME</a>
                                    </li>
                                    <li><a href="#">SHOP</a>
                                    <ul class="sub-menu">
                                    <?php
										foreach($cat_arr as $list){
										?>
										<li><a href="shop.php?id=<?php echo $list['id']?>"><?php echo $list['categories'].">"?></a>
                                    
                                        <?php
											$cat_id=$list['id'];
											$sub_cat_res=mysqli_query($con,"select * from sub_categories where status='1' and categories_id='$cat_id'");
											if(mysqli_num_rows($sub_cat_res)>0){ ?>
                                    <ul class="sub-menu">
                                        <li><?php
													while($sub_cat_rows=mysqli_fetch_assoc($sub_cat_res)){
														echo '<li><a href="shop.php?id='.$list['id'].'&sub_categories='.$sub_cat_rows['id'].'">'.$sub_cat_rows['sub_categories'].'</a></li>
													';
													} ?></li>
                                        
                                    </ul>
                                    <?php } ?>
                                        </li>
										<?php } ?>
                                    </ul>
                                    </li>
                                    <li><a href="contact.php">CONTACT</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <!-- Mobile Menu -->
                    <div class="mobile-menu order-12 d-block d-lg-none col"></div>

                </div>
            </div>
        </div>
        <!-- Header BOttom End -->