<?php
require("header.php");
?>

     <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url(assets/images/hero/hero-1.jpg)">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Contact Us</h1>

                </div>
            </div>
        </div>
    </div>
    <!-- Page Banner Section End -->

 
    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">
            <div class="row row-30 mbn-40">

               <div class="contact-info-wrap col-md-6 col-12 mb-40">
                   <h3>Get in Touch</h3>
                   <p>Whether you’re looking for answers, would like to solve a problem, or just want to let us know how we did, you’ll find.</p>
                   <ul class="contact-info">
                       <li>
                           <i class="fa fa-map-marker"></i>
                           <p>No.47, Siyonwatta, Ambagsthanna, Rattota <br>will be here</p>
                       </li>
                       <li>
                           <i class="fa fa-phone"></i>
                           <p><a href="tel:0777400179">077-7400179</a><a href="tel:0662255431">066-2255431</a></p>
                       </li>
                   </ul>
               </div>

               <div class="contact-form-wrap col-md-6 col-12 mb-40">
                   <h3>Leave a Message</h3>
                   <form action="send_message.php" method="post">
                       <div class="contact-form">
                           <div class="row">
                               <div class="col-lg-6 col-12 mb-30"><input type="text" id="name" name="name" placeholder="Your Name"></div>
                               <div class="col-lg-6 col-12 mb-30"><input pattern="07[1,2,5,6,7,8][0-9]+" maxlength="10" type="mobile" size="10" id="mobile" name="mobile" placeholder="Mobile"></div>
                               <div class="col-lg-6 col-12 mb-30"><input type="email" id="email" name="email" placeholder="Email Address"></div>
                               <div class="col-12 mb-30"><textarea name="message" id="message" placeholder="Message"></textarea></div>
                               
                               <div class="col-12"><input type="submit" name="submit" value="submit" ></div>
                           </div>
                       </div>
                   </form>
                   <p class="form-messege"></p>
               </div>

            </div>
        </div>
    </div>
    <!-- Page Section End -->

<?php
require("footer.php");
?>



