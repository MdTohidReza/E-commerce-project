<?php

    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "movie_ticket_booking";

    $conn = mysqli_connect($server, $username, $password, $database);

    if(!$conn){
        die("Couldn't connect to database: " . mysqli_connect_error());
    }
    // else{
    //     echo "successful";
    // }


?>


