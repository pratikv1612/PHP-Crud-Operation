<?php

    $conn = mysqli_connect("localhost","root","","demo_crud");

    if(!$conn){
        die("connection failed.." . mysqli_connect_error());
    }

?>