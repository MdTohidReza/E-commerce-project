<?php
session_start();
error_reporting(0);
include('includes/config.php');


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
function resend_email_verify($email, $verify_token)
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
    $mail->Subject = "Resend - Email Verification from StyleSnap";

    $email_template = "
    <h2>You have Registered with StyleSnap</h2>
    <h5>Verify your email address to Login with the below given link</h5>
    <br/><br/>
    <a href='http://localhost/project/verify-email.php?token=$verify_token'>Click Here To Verify</a>
    ";

    $mail->Body = $email_template;
    $mail->send();
}

if(isset($_POST['resend_email_verify_btn']))
{
    if(!empty(trim($_POST['email'])))
    {
        $email = mysqli_real_escape_string($con,$_POST['email']);

        $checkemail_query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
        $checkemail_query_run = mysqli_query($con, $checkemail_query);

        if(mysqli_num_rows($checkemail_query_run) > 0)
        {
            $row = mysqli_fetch_array($checkemail_query_run);
            if($row['verify_status'] == "0")
            {
                $name = $row['name'];
                $email = $row['email'];
                $verify_token = $row['verify_token'];
                resend_email_verify($email,$verify_token);
                echo "<script>
                    alert('Verification Email Link has been sent to your email address.!');
                    window.location.href='login-form.php';
                    </script>";
                exit(0);

            }
            else
            {
                echo "<script>
                    alert('Email is already verified. Please Login');
                    window.location.href='login-form.php';
                    </script>";
                exit(0);
            }

        }
        else
        {
            echo "<script>
                    alert('Email is not registered. Please Register now.!');
                    window.location.href='login-form.php';
                    </script>";
            exit(0);
        }
    }
    
}

?>