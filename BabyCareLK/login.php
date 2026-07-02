<?php
require('header.php');
require_once('controllerUserData.php');
?>

     <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url(assets/images/hero/hero-1.jpg)">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Login</h1>

                </div>
            </div>
        </div>
    </div>

     <!-- Login Section Start -->      
    <div class="section section-margin">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-8 m-auto">
                    <div class="login-wrapper">
                        <br><br>
                        <!-- Login Title & Content Start -->
                        <div class="section-content text-center mb-5">
                            <h2 class="title mb-2">Login</h2>
                            <p class="desc-content">Please login using account detail bellow.</p>
                        </div>
                        <!-- Login Title & Content End -->

                        <!-- Form Action Start -->
                        <form action="" method="post">
                        <?php
								if(count($errors) > 0){
									?>
									<div class="alert alert-danger text-center">
										<?php
										foreach($errors as $showerror){
											echo $showerror;
										}
										?>
									</div>
									<?php
								}
							?>

                            <!-- Input Email Start -->
                            <div class="single-input-item mb-3">
                                <input type="email" name="email" placeholder="Enter Your Email" required>
                            </div>
                            <!-- Input Email End -->

                            <!-- Input Password Start -->
                            <div class="single-input-item mb-3">
                                <input type="password" name="password" placeholder="Enter your Password" required>
                            </div>
                            <!-- Input Password End -->

                            <!-- Checkbox/Forget Password Start -->
                            <div class="single-input-item mb-3">
                                <div class="login-reg-form-meta d-flex align-items-center justify-content-between">
                                    <a href="forgot-password.php" class="forget-pwd mb-3">Forget Password?</a>
                                </div>
                            </div>
                            <!-- Checkbox/Forget Password End -->

                            <!-- Login Button Start -->
                            <div class="single-input-item mb-3">
                                <button class="btn btn-outline-primary" name="login">Login</button>
                            </div>
                            <!-- Login Button End -->

                            <!-- Creat New Account Start -->
                            <div class="lost-password">
                                <a href="register.php">Creat Account</a>
                            </div>
                            <!-- Creat New Account End -->

                        </form>
                        <!-- Form Action End -->

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Login Section End -->

<?php
require('footer.php');
?>