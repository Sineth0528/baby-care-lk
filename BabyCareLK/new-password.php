<?php 
require ('header.php');
require_once ('controllerUserData.php');
$email = $_SESSION['email'];
if($email == false){
    ?>
	<script>
	window.location.href='login.php';
	</script>
	<?php
}
?>


     <!-- Login Section Start -->      
     <div class="section section-margin">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-8 m-auto">
                    <div class="login-wrapper">
                        <br>
                        <!-- Login Title & Content Start -->
                        <!-- <div class="section-content text-center mb-5">
                            <h2 class="title mb-2">Login</h2>
                            <p class="desc-content">Please login using account detail bellow.</p>
                        </div> -->
                        <!-- Login Title & Content End -->

                        <!-- Form Action Start -->
                        <form action="" method="post">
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
                            <!-- Input Email Start -->
                            <div class="single-input-item mb-3">
                                <input type="password" name="password" placeholder="Enter your Password">
                            </div>
                            <!-- Input Email End -->

                            <!-- Input Password Start -->
                            <div class="single-input-item mb-3">
                                <input type="password" name="cpassword" placeholder="Enter your Password">
                            </div>
                            <!-- Input Password End -->

                            <!-- Checkbox/Forget Password Start -->
                           
                            <!-- Checkbox/Forget Password End -->

                            <!-- Login Button Start -->
                            <div class="single-input-item mb-3">
                                <button class="btn btn-primary btn-lg btn-block"type="submit" name="change-password" >Login</button>
                            </div>
                            <!-- Login Button End -->

                            <!-- Creat New Account Start -->
                           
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