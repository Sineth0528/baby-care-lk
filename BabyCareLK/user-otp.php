<?php 
require('header.php');
require_once ('controllerUserData.php');
$email = $_SESSION['email'];
if($email == false){
    ?>
	<script>
	window.location.href='login-user.php';
	</script>
	<?php
}
?>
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
                            <h2 class="title mb-2">OTP</h2>
                            <p class="desc-content">Check Your Email and please enter your OTP bellow.</p> <br>
                        </div>
                        <!-- Login Title & Content End -->

                        <!-- Form Action Start -->
                        <form action="user-otp.php" method="post" id="form">
                        <?php 
                        if(isset($_SESSION['info'])){
                            ?>
                            <div class="alert alert-success text-center">
                                <?php echo $_SESSION['info']; ?>
                            </div>
                            <?php
                        }
                        ?>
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

                            <!-- Input OTP Start -->
                            <div class="single-input-item  mb-3 ">
								<input type="number" placeholder="Enter your OTP here"  name="otp" required />
                                
                            </div>
                            
                            <!-- Register Button Start -->
                            <div class="single-input-item mb-3">
                                <button class="btn btn-primary btn-lg btn-block" name ="check" >Register</button>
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



