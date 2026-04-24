<?php
    session_start();
    include("../dbm/connection.php");

    if(empty($_POST['email_address']) || empty($_POST['user_name']) || empty($_POST['pwd'])) {
        header('location: ../pages/');
    }
    else {
        $username = $_POST["user_name"];
        $email = $_POST["email_address"];
        $password = $_POST["pwd"];
        
        // Check if the email exists
        $sql = "SELECT email, pwd FROM useraccount WHERE email=? AND pwd=?";
        $stmt_check_email = $con->prepare($sql);
        $stmt_check_email->bind_param("ss", $email, $password);
        $stmt_check_email->execute();
        $result_check_email = $stmt_check_email->get_result(); 
        
        if($result_check_email->num_rows == 1) {
            // Account exists
            $_SESSION['username'] = $username;
            $_SESSION['useremail'] = $email;
            $_SESSION['loggedin'] = true;
            echo $_SESSION['loggedin'];
        } 
        else {
            echo "notfound";
        }
    }    
?>