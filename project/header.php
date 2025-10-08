<?php
session_start();
if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
    $loggedin = true;
}
else{
    $loggedin = false;
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Online Movie Ticket</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<link rel="icon" href="images/logo.png">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
<!-- font-awesome-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
        * {box-sizing: border-box}

        /* Add padding to containers */
        .container {
        padding: 16px;
        }

        /* Full-width input fields */
        textarea,input[type=text],  input[type=password], input[type=tel], input[type=number] , input[type=date]{
        width: 100%;
        padding: 15px;
        margin: 5px 0 22px 0;
        display: inline-block;
        border: none;
        background: #f1f1f1;
        }

        textarea,input[type=text]:focus, input[type=password]:focus {
        background-color: #ddd;
        outline: none;
        }

        /* Overwrite default styles of hr */
        hr {
        border: 1px solid #f1f1f1;
        margin-bottom: 25px;
        }

        /* Set a style for the submit/register button */
        .registerbtn {
        background-color: maroon;
        color: black;
        padding: 16px 20px;
        margin: 8px 0;
        border: none;
        cursor: pointer;
        width: 50%;
        opacity: 0.9;
        
        }

        .registerbtn:hover {
        opacity:1;
        }

        /* Add a blue text color to links */
        a {
        color: dodgerblue;
        }

        /* Set a grey background color and center the text of the "sign in" section */
        .signin {
        background-color: #f1f1f1;
        text-align: center;
        }

        div.seatCharts-seat.available {
	background-color: #949494;
    padding:2%;
	}
    </style>
<!-- //this is jquery -->







</head>
<body>

<nav class="navbar navbar-expand-md navbar-dark" style="background-color:#008080;">
    <a class="navbar-brand" href="#"><img src="images/movie-icon.png" style="width: 40px;"></a>
    <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#collapsibleNavId" aria-controls="collapsibleNavId"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavId">
        <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
            <li class="nav-item">
                <a class="nav-link" href="index.php">Home </a>
            </li>
        
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="" id="dropdownId" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Movie</a>
                <div class="dropdown-menu" aria-labelledby="dropdownId">
                    <a class="dropdown-item" href="commingsoon.php">Coming Soon</a>
                    <a class="dropdown-item" href="nowshowing.php">Now Showing</a>
                </div>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="booking.php">Book Ticket</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="about.php">About</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="contact.php">Contact</a>
            </li>
        </ul>

<ul class="navbar-nav ">
<?php
    if(!$loggedin)
    {
        echo '
            <li class="nav-item">
                <!-- Button Register trigger modal -->
                <a class="nav-link"  data-toggle="modal" data-target="#modelId">Register</a>
            </li>
                <!-- Button LOgin trigger modal -->

        
            <li class="nav-item">
                <a class="nav-link" data-toggle="modal" data-target="#modelId1">Login</a>
            </li>';
    }

    if($loggedin)
    {
           echo '<li class = "nav-item">
            <a class= "nav-link" href = "logout.php">Logout</a>
           </li>';
    }
?>
</ul>
        <!-- <form class="form-inline my-2 my-lg-0">
            <input class="form-control mr-sm-2" type="text" placeholder="Search">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form> -->
    </div>
</nav>




<!-- register Modal -->
<div class="modal fade" id="modelId" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #008080; color:black;">
                <!-- <h5 class="modal-title">Register</h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
            </div>
            <div class="modal-body">
            <!-- form section start from here  -->
            <form method="post" action="register.php">
                <div class="container" style="color:#008080;">
                    <center>
                        <h1>Customer Register</h1>
                        <p>Please fill in this form to create an account.</p>
                    </center>

                    <hr>

                    <label for="username"><b>First Name</b></label>
                    <input type="text" style="border-radius:30px;" placeholder="Enter Your First Name" name="reg_f_name" id="username" required>

                    <label for="username"><b>Last Name</b></label>
                    <input type="text" style="border-radius:30px;" placeholder="Enter Your Last Name" name="reg_l_name" id="username" required>

                    <label for="email"><b>Email</b></label>
                    <input type="text" style="border-radius:30px;" placeholder="Enter Email" name="reg_email" id="email" required>

                    <label for="number"><b>phone Number</b></label>
                    <input type="tel" style="border-radius:30px;" placeholder="Enter number" name="reg_number_txt" id="number" required>

                    <label for="number"><b>Select Gender</b></label>
                    <br>
                    <input type="radio" style="border-radius:30px;margin-right:2%" value="male" name="reg_gender_txt" id="gender" required>Male
                    <input type="radio" style="border-radius:30px;margin-left:5%;margin-right:2%;" value="female" name="reg_gender_txt" id="gender" required>Female

                    <br><br>
                    <label for="psw"><b>Password</b></label>
                    <input type="password" style="border-radius:30px;" placeholder="Enter Password" name="reg_psw" id="psw" required>

                    <label for="psw-repeat"><b>Repeat Password</b></label>
                    <input type="password" style="border-radius:30px;" placeholder="Repeat Password" name="psw_repeat" id="psw_repeat" required>

            
                    
                    <button type="submit" class="btn" name="btn_reg" style="background-color:#008080; cursor:pointer;color:white;">Register</button>
                    <hr>
                </div>

                <div class="container">
                    <p>Already have an account? <a  style="color:gray" data-toggle="modal" data-target="#modelId1" data-dismiss="modal">Log in</a>.</p>
                </div>
            </form>
            <!-- end section of form -->

            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn" style="background-color: maroon; color:white;">Register</button>
            </div> -->
        </div>
    </div>
</div>




<!--  Login in Modal1 -->
<div class="modal fade" id="modelId1" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: m#008080; color:black;">
                <!-- <h5 class="modal-title">Login</h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
            </div>
            <div class="modal-body">
                <!-- form for login start from here -->
                <form method="post" action="login.php">
                    <div class="container" style="color:#008080;">
                        <center>
                            <h1>Login</h1>
                        </center>
                    <hr>
                        <label for="email"><b>Email</b></label>
                        <input type="text" style="border-radius:30px;" placeholder="Enter Email" name="log_email" id="email" required>

                        <label for="psw"><b>Password</b></label>
                        <input type="password" style="border-radius:30px;" placeholder="Enter Password" name="log_psw" id="psw" required>

                        <button type="submit" name="btn_login" class="btn" style="background-color:#008080;color:white; cursor:pointer;">Login</button>
                    </div>
                </form>
                <!-- form end here -->

            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn" style="background-color:maroon;color:white;">Login</button>
            </div> -->
        </div>
    </div>
</div>
        


<!-- php for registration part  -->
