<?php
require('header.php');
require_once ('controllerUserData.php');
?>

     <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url(assets/images/hero/hero-1.jpg)">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Register</h1>

                </div>
            </div>
        </div>
    </div>
    <!-- Page Banner Section End -->

    <!-- Register Section Start -->  
    <div class="section section-margin" >
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-8 m-auto">
                    <!-- Register Wrapper Start -->
                    <div class="register-wrapper">
                        <br>
                        <!-- Login Title & Content Start -->
                        <div class="login-register-form-wrap">
                            <h2 class="title mb-2">Create Account</h2>
                            <p class="desc-content">Please Register using account detail bellow.</p>
                        </div>
                        <!-- Login Title & Content End -->

                        <!-- Form Action Start -->
                        <form action="register.php" method="post">
                        <?php
							if(count($errors) == 1){
								?>
								<div class="alert alert-danger text-center">
									<?php
									foreach($errors as $showerror){
										echo $showerror;
									}
									?>
								</div>
								<?php
							}elseif(count($errors) > 1){
								?>
								<div class="alert alert-danger">
									<?php
									foreach($errors as $showerror){
										?>
										<li><?php echo $showerror; ?></li>
										<?php
									}
									?>
								</div>
								<?php
							}
							?>

                            <!-- Input First Name Start -->
                            <div class="single-input-item  mb-3 ">
                            <input type="text" name="name" id="name" placeholder="Enter Your Name" required>
				            <span class="field_error" id="name_error"></span>
                                
                            </div>
                            <!-- Input First Name End -->

                            <!-- Input Last Name Start -->
                            <div class="single-input-item mb-3" id="lastname">
                            <input type="email" name="email" id="email" placeholder="Email" required>
				            <span class="field_error" id="email_error"></span>
                                
                            </div>
                            <!-- Input Last Name End -->

                            <!-- Input phonenum -->
                            <div class="single-input-item mb-3" id="tp" >
                            <input type="tel" name="mobile" pattern="07[1,2,5,6,7,8][0-9]+" maxlength="10" id="mobile" placeholder="Mobile" required>
				            <span class="field_error" id="mobile_error"></span>
                            </div>
                            <!-- phone num -->

                            <!-- address -->
                            <div class="single-input-item mb-3">
                            <input type="password" name="password" id="password" placeholder="Password" required>
				            <span class="field_error" id="password_error"></span>
                            </div>
                            <!-- address End -->

                            
                            <div class="single-input-item mb-3">
                            <input type="password" name="cpassword" id="cpassword" placeholder="Again Password" required>
				            <span class="field_error" id="password_error"></span>
                            </div>
                            

                            <!-- Register Button Start -->
                            <div class="single-input-item mb-3">
                                <button class="btn btn-primary" name ="signup" id='submit'>Register</button>
                            </div>
                            <!-- Register Button End -->

                        </form>
                        <!-- Form Action End -->

                    </div>
                    <!-- Register Wrapper End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Register Section End -->

<?php
require('footer.php');
?>



