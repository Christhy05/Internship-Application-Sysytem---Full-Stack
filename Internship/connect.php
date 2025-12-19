<?php
    $servername = "localhost";
    $user = "root";
    $password ="2000";
    $db = "intern_application";

    $conn = new mysqli($servername,$user,$password, $db);
    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error)."<br>";
    }else{
        // echo "Connected successfully";
    }
?>