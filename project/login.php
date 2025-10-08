<?php
include 'conn.php';
$login = false;
$showerror = false;
if($_SERVER["REQUEST_METHOD"] == 'POST')
{
    $username = $_POST['log_email'];
    $password = $_POST['log_psw'];

    $fetchUser = "SELECT * FROM register WHERE email='$username' ";
    $result = mysqli_query($conn, $fetchUser);
    $num = mysqli_num_rows($result);
    if($num == 1){
        while($row = mysqli_fetch_array($result)){
            if(password_verify($password, $row["r_password"])){
                $login = true;
                session_start();
                $_SESSION["username"] = $row["f_name"];
                $_SESSION['loggedin'] = true;
                header('location: index.php');
            }
            else{
                echo'Please Enter Correct password';
            }
        }
    }
    else{
        echo 'Please Enter Correct Username';
    }
}


