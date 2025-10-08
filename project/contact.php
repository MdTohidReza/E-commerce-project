<?php
include'header.php';
include 'conn.php';

?>


<section class="min-height:450px;">
    <div class="container">

        <div class=" col-md-12" style="color:#008080;">
                    <center>
                        <h1>Contact Us</h1>
                        <h5>GET IN TOUCH</h5>
                        <p>We'd love to talk about how we can work together.Send us message below and we'll respond as soon as possible</p>
                    </center>
        </div>

        <div class="row"style="color: white;">
            <!-- This section is information detail provide by admin -->
            <div class="col md-6 mt-5 mb-5" style="border-radius: 30px;background-color:#008080">
            <h2 class="mt-5 pl-5" >Contact Information</h2>
            <p class="mt-1 pl-5">Our team will get back to you with in 24hours</p>

            <p class="mt-5 pl-5" ><i class="fa fa-phone  mt-3"></i>&nbsp;+977-9819817114</p>
            <p class="mt-1 pl-5" ><i class="fa fa-envelope mt-3"></i>&nbsp;movieticket@live.com</p>
            <p class="mt-1 pl-5" ><i class="fa fa-map-marker mt-3"></i>&nbsp;movieticket@live.com</p>
            
            <h2 class="mt-3 pl-5" >Join Us</h2>
        <div class="mb-5">
            <a href="#" class="mt-5 pl-5" style="color: white;"><i class="fa fa-facebook-square fa-2x mt-3"></i></a>
            <a href="#" class="mt-5 pl-3" style="color: white;"><i class="fa fa-twitter-square fa-2x mt-3"></i></a>
            <a href="#" class="mt-5 pl-3" style="color: white;"><i class="fa fa-instagram fa-2x mt-3"></i></a>
            <a href="#" class="mt-5 pl-3" style="color: white;"><i class="fa fa-linkedin-square fa-2x mt-3"></i></a>

        </div>
            </div>
<!-- This portion is for contact information to to fill  -->
            <div class="col-md-6">
                <form method="post">
                    <div class="container" style="color:#008080;">
                

                    <label for="username"><b>First Name</b></label>
                    <input type="text" style="border-radius:30px;" placeholder="Enter First Name" name="f_name" id="username" required>

                    <label for="username"><b>Last Name</b></label>
                    <input type="text" style="border-radius:30px;" placeholder="Enter Last Name" name="l_name" id="username" required>

                    <label for="email"><b>Email</b></label>
                    <input type="text" style="border-radius:30px;" placeholder="Enter Email" name="email" id="email" required>

                    <label for="number"><b>Number</b></label>
                    <input type="tel" style="border-radius:30px;" placeholder="Enter number" name="number" id="number" required>

                    <label for="message"><b>Message</b></label>
                    <textarea name="message" id="message" rows="4" style="resize: none;width:100%;border-radius:30px;"></textarea>

                    <button type="submit" name="btn_submit" class="btn" name="btn_reg" style="background-color:#008080;color:white;">Send Message</button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>

</section>

<?php
    if($_SERVER["REQUEST_METHOD"] == 'POST')
    {
        $first_name = $_POST['f_name'];
        $last_name = $_POST['l_name'];
        $email = $_POST['email'];
        $c_number = $_POST['number'];
        $message = $_POST['message'];
    

    $insertData = "INSERT INTO contact(f_name, l_name, email, c_number, c_message) VALUES ('$first_name', '$last_name', '$email','$c_number','$message'); ";

    $result = mysqli_query($conn,$insertData);
    if($result){
        ?>
        <script> alert (" Inserted successfully");</script>
        <?php
    
    }
    else{
    
        die("Can't insert data");
    }
    }
    include("footer.php");
?>
