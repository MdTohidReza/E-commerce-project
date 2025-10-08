<!-- video 13  and 14 herne for booking link into database -->

<?php

    include 'conn.php';
    include("header.php");
     if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] != true){
    
    // include("header.php");
    echo '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>error! </strong>'.'Please Login First'.'

            </div>';
            
    exit();
}


    $checked_value=0;
    if(isset($_POST["btn_booking"]))
    {
    
    // $cust_id=$_POST["cust_id"];
    // $show_id=$_POST["show_id"];
    $no_tikt=$_POST["no_ticket"];
    $bkng_date=$_POST["booking_date"];
    $total_amnt=(200 * $no_tikt);
    $seat_number=$_POST["seat_dt"];
    $seat_arr=explode(", ",$seat_number);
    }
    


?>

<script>
$(document).ready(function() {
    for(i=1;i<=4;i++)
    {
    for(j=1;j<=10;j++)
    {
        $('#seat_chart').append('<div class="col-md-2 mt-2 mb-2 ml-2 mr-2 text-center" style="background-color:grey;color:white"><input type="checkbox" id="seat" value="R'+(i+'S'+j)+'" name="seat_chart[]" class="mr-2  col-md-2 mb-2" onclick="checkboxtotal();" >R'+(i+'S'+j)+'</div>')
    }

    }
});



function change_option(mvalue)
{

    sessionStorage.setItem("movie_id_of_option", mvalue.value);
    alert(sessionStorage.getItem('movie_id_of_option'));


}




function checkboxtotal()
{
var seat=[];
$('input[name="seat_chart[]"]:checked').each(function(){
    seat.push($(this).val());
});

var st=seat.length;
document.getElementById('no_ticket').value=st;
var total="Rs. "+(st*250);
$('#price_details').text(total);

  // $('#seat_details').text(seat.join(", "));
$('#seat_dt').val(seat.join(", "));
}

</script>

<section class="mt-5">
    <h3 class="text-center"  style="color: #008080;">Book Your Ticket Now</h3>
<div class="container">
    <div class="row">
        <div class="col-md-7">
                <div id="seat-map" id="seatCharts">
                    <h3 class="text-center mt-5"  style="color :#008080;">Select Seat</h3>
                    <hr>
                    <label class="text-center" style="width:100%;background-color: #008080;color:black;padding:2%">
                        SCREEN
                    </label>

                    <div class="row" id="seat_chart">
                    </div>

                </div>

                <h6 class="mt-3"  style="color: #008080;">Total Ticket Price</h6>
                <p class="mt-1" id="price_details"></p>
        </div>
        <div class="col-md-5">
                <form method="post" class="mt-5">
                    <div class="container" style="color: #008080;">
                  
                    
                        </select>
                        </div>

                        <label for="psw"><b>No. of Tickets</b></label>
                        <input type="number" style="border-radius:30px;" id="no_ticket" name="no_ticket"  required>

                        <label for="psw-repeat"><b>Seat Deatils</b></label>
                        <input type="text" style="border-radius:30px;" name="seat_dt" id="seat_dt" required>

                        <label for="number"><b>Booking Date</b></label>
                        <input type="date" style="border-radius:30px;" name="booking_date"  required>
                            
                        <button type="submit" name="btn_booking" class="btn" style="background-color:#008080;color:black;">Confirm Booking</button>
                        <hr>
                    </div>

                

                </form>
        </div>
    </div>
</div>
</section>


<?php
if($_SERVER["REQUEST_METHOD"]=='POST'){
    $totalSeat = $_POST['no_ticket'];
    $seatDetails = $_POST['seat_dt'];
    $revDate = $_POST['booking_date'];

    $insertData = "INSERT INTO booking(t_no,s_details,rev_date) 
    VALUES ('$totalSeat', '$seatDetails', '$revDate')";

    $result = mysqli_query($conn, $insertData);
    if($result){
        echo '
            <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>success! </strong>Ticket Booked .
            </div>';

    }

}

include("footer.php");

?>