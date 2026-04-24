<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "getpackgo";

    $con = new mysqli($servername, $username, $password, $dbname) or die("Connection failed: " . $con->connect_error);
?>