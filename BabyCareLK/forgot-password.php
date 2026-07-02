<?php 
require ('header.php');
require_once ('controllerUserData.php');


?>

     <!-- Login Section Start -->      
     <div class="section section-margin">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-8 m-auto">
                    <div class="login-wrapper">
                        <br>
                        <!-- Login Title & Content Start -->
                        <div class="section-content text-center mb-5">
                            <h2 class="title mb-2">Forgot password</h2>
                            <p class="desc-content">Please enter your using email bellow.</p>
                        </div>
                        <!-- Login Title & Content End -->

                        <!-- Form Action Start -->
                        <form action="forgot-password.php" method="post">
                        <?php
                    if(count($errors) > 0){
                        ?>
                        <div class="alert alert-danger text-center">
                            <?php 
                                foreach($errors as $error){
                                    echo $error;
                                }
                            ?>
                        </div>
                        <?php
                    }
                ?>
                            <!-- Input Email Start -->
                            <div class="single-input-item mb-3">
                                <input type="email" name="email" placeholder="Enter Your Email">
                            </div>

                            <!-- Login Button Start -->
                            <div class="single-input-item mb-3">
                                <button class="btn btn-primary btn-lg btn-block"type="submit" name="check-email" >Send OTP</button>
                            </div>
                            <!-- Login Button End -->

                            <!-- Creat New Account Start -->
                            <!-- <div class="lost-password">
                                Don't Have Account? Click <b>Create Account</b> Button
                                <a class="btn btn-warning" href="register.html" role="button">Creat Account</a>
                            </div> -->
                            <!-- Creat New Account End -->

                        </form>
                        <!-- Form Action End -->

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Login Section End -->


<?php require('footer.php') ?>