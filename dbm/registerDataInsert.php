<?php
    session_start();
    include("../dbm/connection.php");

    $username = $_POST["user_name"];
    $firstname = $_POST["first_name"];
    $lastname = $_POST["last_name"];
    $email = $_POST["email_address"];
    $password = $_POST["pwd"];

    $stmt = $con->prepare("INSERT INTO useraccount(username, firstName, lastName, email, pwd) VALUES (?, ?, ?, ?, ?);");
    
    $sql = "SELECT email FROM useraccount WHERE email=$email";
    $result = $con->query($sql);

    if($result->num_rows > 0) {
        // echo "<script>alert('Account already exists');</script>";
        $accExist = 1;
        echo $accExist;
    } 
    else {
        $stmt->bind_param($username, $firstname, $lastname, $email, $password);
        $stmt->execute();

        $_SESSION['username'] = $username;
        
        echo "registered";
    }
?>