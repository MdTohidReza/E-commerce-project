<?php
include("conn.php");
include("header.php");
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] != true){
    
    // include("header.php");
    echo '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>error! </strong>'.'Please Login First'.'

            </div>';
            
    exit();
}

?>





<section class="mt-5">
    <h2 class="text-center" style="color: #008080;">Now Showing</h2>

<div class="container">
    <div class="row">
        <div class="col-md-3">
            <img src="images/Landon_Nahi_Jaounga.jpg" style="width: 100%; height:250px;"/>
            <h5>Landon_Nahi_Jaounga</h5>
            <p><b>Release Date  : 2020-02-25</b></p>
            <p><b>Industry      : Bollywood</b></p>
            <p><b>Language      : Hindi</b></p>
            <p><b>Genere  : 1</b></p>
            <a  class="btn"   style="background-color:#008080;color:white; width:100%" href="booking.php">Book Ticket</a>
        </div>
        <div class="col-md-3">
            <img src="images/movie1.jpg" style="width: 100%; height:250px;"/>
            <h5> Animal</h5>
            <p><b>Release Date  : 2022-08-25</b></p>
            <p><b>Industry      : Bollywood</b></p>
            <p><b>Language      : Hindi</b></p>
            <p><b>Genere  : 1</b></p>
            <a  class="btn"   style="background-color:#008080;color:white; width:100%" href="booking.php">Book Ticket</a>
        </div>
        
    </div>
    
</div>

</section>



<?php
include("footer.php");
?>