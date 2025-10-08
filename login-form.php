<?php
session_start();
error_reporting(0);
include('includes/config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendemail_verify($email,$verify_token)
{
    $store_name = "StyleSnap";
    $mail = new PHPMailer(true);
    // $mail->SMTPDebug = 2;
    $mail->isSMTP();
    $mail->SMTPAuth = true;

    $mail->Host = "smtp.gmail.com";
    $mail->Username = "prashantyadav.com.np@gmail.com";
    $mail->Password = "jsmq utra ltoe xayp";

    $mail->SMTPSecure = "tls";
    $mail->Port = 587;

    $mail->setFrom("prashantyadav.com.np@gmail.com",$store_name);
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = "Email Verification from StyleSnap";

    $email_template = "
    <h2>You have Registered with StyleSnap</h2>
    <h5>Verify your email address to Login with the below given link</h5>
    <br/><br/>
    <a href='http://localhost/project/verify-email.php?token=$verify_token'>Click Here To Verify</a>
    ";

    $mail->Body = $email_template;
    $mail->send();
    echo "Message has been Sent";
}

// Code user Registration
if(isset($_POST['submit']))
{
$name=$_POST['fullname'];
$email=$_POST['emailid'];
$contactno=$_POST['contactno'];
$password=md5($_POST['password']);
$verify_token = md5(rand());  

$query=mysqli_query($con,"insert into users(name,email,contactno,password,verify_token) values('$name','$email','$contactno','$password','$verify_token')");
if($query)
{
    sendemail_verify("$email","$verify_token");
	echo "<script>
                    alert('Registration Successfull.! Please verify your Email Address.');
                    window.location.href='login-form.php';
          </script>";
}
else{
    echo "<script>
                alert('Registration Failed');
                window.location.href='login-form.php';
            </script>";
}
}

// Code for User login
if(isset($_POST['login']))
{
   $email=$_POST['email'];
   $password=md5($_POST['password']);
$query=mysqli_query($con,"SELECT * FROM users WHERE email='$email' and password='$password' LIMIT 1");
$num=mysqli_fetch_array($query);
if($num>0)
{
    if ($num['verify_status'] == "1")
    {
        $extra="index.php";
        $_SESSION['login']=$_POST['email'];
        $_SESSION['id']=$num['id'];
        $_SESSION['username']=$num['name'];
        $uip=$_SERVER['REMOTE_ADDR'];
        $status=1;
        $log=mysqli_query($con,"insert into userlog(userEmail,userip,status) values('".$_SESSION['login']."','$uip','$status')");
        header("location:index.php");
        exit();
    }
    else
    {
        echo "<script>
        alert('Please Verify Your Email Address to Login');
        window.location.href='login-form.php';
        </script>";
        exit(0);
    }
}
else
{
$extra="login-form.php";
$email=$_POST['email'];
$uip=$_SERVER['REMOTE_ADDR'];
$status=0;
$log=mysqli_query($con,"insert into userlog(userEmail,userip,status) values('$email','$uip','$status')");
// header("location:login-form.php");
// $_SESSION['errmsg']="Invalid Email Id or Password";

echo "<script>
        alert('Invalid Email Id or Password');
        window.location.href='login-form.php';
    </script>";

exit();
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta -->
		<meta charset="utf-8">
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
		<meta name="description" content="">
		<meta name="author" content="">
	    <meta name="keywords" content="MediaCenter, Template, eCommerce">
	    <meta name="robots" content="all">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="./login-form.css">

    <title>StyleSnap | Login/Register Page</title>

    <!-- script for password and confirmpassword check -->
    <script type="text/javascript">
        function valid()
        {
            if(document.register.password.value!= document.register.confirmpassword.value)
                {
                    alert("Password and Confirm Password Field do not match  !!");
                    document.register.confirmpassword.focus();
                    return false;
                }
            return true;
        }
    </script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function userAvailability() {
    $("#loaderIcon").show(); // Show loader
    jQuery.ajax({
        url: "check_availability.php",
        data: 'email=' + $("#emailid").val(),
        type: "POST",
        success: function(data) {
            $("#user-availability-status1").html(data); // Update status
            $("#loaderIcon").hide(); // Hide loader
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error); // Log error
            console.log("XHR Object:", xhr);
            console.log("Status:", status);
        }
    });
}
    </script>
    <style> 
    .forgot-password { 
        /* display: block;  */
        color: blue; 
        /* text-align: right;  */
        text-decoration: none; /* Remove underline */ 
    } 
    
    .forgot-password:hover { 
        text-decoration: underline; /* Add underline on hover */ 
        } 
    
    .recoverpass{
        text-align: right;
        margin-right: 10px;
    }

</style>

<style>
    a.back{
	position: absolute;
	top: 30px;
	right: 20px;
	color: #fff200;
	/* background: #201f29; */
    background: linear-gradient(to bottom, #0f0c29, #302b63, #24243e);
	box-shadow: 0 0 20px #fff200;
	font-size: 20px;
	padding: 15px 30px;
    border-radius: 25px;
	letter-spacing: 3px;
	text-decoration: none;
	text-transform: uppercase;
	transition: .2s;
}

a.back:hover{
	color:#201f29;
	background:  #fff200;
	box-shadow: 0 0 30px #fff200, 0 0 50px #fff200;
	-webkit-box-reflect: below 5px linear-gradient(to bottom, transparent, rgba(0,0,0,0.3), rgba(0,0,0,0.8));
	transition-delay: .1s;
}
</style>
</head>
<body>
    <div class="main">
        <input type="checkbox" id="chk" aria-hidden="true">

        <div class="signup">
            <!-- <div class="alert">
                php code
                    if(isset($_SESSION['status']))
                    {
                        echo "<h4>".$_SESSION['status']."</h4>";
                        unset($_SESSION["status"]);
                    }
                
            </div> -->
            <form role="form" method="post" name="register" onSubmit="return valid();">
                <label for="chk" aria-hidden="true">Sign Up</label>
                
                <input type="text" name="fullname" id="fullname" placeholder="Full Name *" required>
                
                <input type="email" name="emailid" id="emailid" placeholder="Email *" onBlur="userAvailability()" required="">
                <span id="user-availability-status1" style="font-size:12px;"></span>
               
                <input type="text" id="contactno" name="contactno" placeholder="Phone Number *" pattern="[0-9]{10}" title="Enter valid Phone number" maxlength="10" required="">
               
                <input type="password" name="password" id="password" placeholder="Password *" required>

                <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password *" required>
                
                <button type="submit" id="submit" name="submit">Sign Up</button>
            </form>
        </div>

        <div class="login">
            <form action="" method="post">
            
                <span style="color:red;" >
                <?php
                    echo htmlentities($_SESSION['errmsg']);
                ?>

                <?php
                    echo htmlentities($_SESSION['errmsg']="");
                ?>
                </span>

                <label for="chk" aria-hidden="true">Login</label>

                <!-- <label class="login-info" for="exampleInputEmail1">Email Address <span style="color:red;">*</span> </label> -->
		        <input type="email" name="email" id="exampleInputEmail1" placeholder="Email *" required> 

                <!-- <label class="login-info" for="exampleInputPassword1">Password <span style="color:red;">*</span></label> -->
		        <input type="password" name="password"  id="exampleInputPassword1" placeholder="Password *" required>
                
                <div class="recoverpass">
                <a href="forgot-password.php" class="forgot-password">Forgot your Password?</a>
                </div>
                
                <button type="submit" name="login">Login</button> 
              <br>
            
                <hr style=" height: 10px;
                        border: 1;
                        box-shadow: inset 0 9px 9px -3px rgba(11, 99, 184, 0.8);
                        -webkit-border-radius: 5px;
                        -moz-border-radius: 5px;
                        -ms-border-radius: 5px;
                        -o-border-radius: 5px;
                        border-radius: 5px;" 
                />

                <h5 class="recoverpass">Did not receive your Verification Email? <a href="resend-email-verification.php" class="forgot-password" > Resend Email</a></h5>


                <div class="footer">
		            
	            </div>
            </form>
        </div>

    </div>
<a class="back" href="index.php">Back to Home Page</a>  

<!--  ##For Popup code 
<script src="script.js"></script>
 onclick="createPopupWin('http://localhost/project/resend-email-verification.php', 'Resend Email', 400, 200);" -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>