<?php
include 'conn.php';
if($_SERVER["REQUEST_METHOD"] == 'POST')
{
    $first_name = $_POST['reg_f_name'];
    $Last_name = $_POST['reg_l_name'];
    $email = $_POST['reg_email'];
    $number = $_POST['reg_number_txt'];
    $password = $_POST['reg_psw'];
    $r_password = $_POST['psw_repeat'];

    $exist = "SELECT * FROM register WHERE email='$email'";
    $result = mysqli_query($conn,$exist);
    $num = mysqli_num_rows($result);
    if($num>0){
        echo 'user already exists';
    }
    else{

        if($password == $r_password){
            $hash = password_hash($password,PASSWORD_DEFAULT);
            $insertIntoReg = "INSERT INTO register(f_name, l_name, email, phone, r_password,date) VALUES ('$first_name', '$Last_name', '$email', '$number', '$hash', current_timestamp())";

            $result = mysqli_query($conn, $insertIntoReg);
            if($result){
                
    
                header("location: index.php");
            
            }
        }
        else{

            ?>
                <script>alert ("Entered Password Not Matched"); </script>
            <?php
        
        }
    }


}

?>