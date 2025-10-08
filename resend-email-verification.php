<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resend Email Verification</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
 <div class="form-container">
        <h2>Resend Email Verification</h2>
        <form action="resend-code.php" method="post">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter Email Address" required>
            <button type="submit" name="resend_email_verify_btn">Submit</button>
        </form>
    </div>
</body>

</html>