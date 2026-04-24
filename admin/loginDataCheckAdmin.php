<?php
    session_start();
    include("../pages/template.html");
    include("../dbm/connection.php");

    $error_msg = "";
    if (isset($_POST["Login"])) {
        setcookie("holdername", $_POST["holder_name_name"]);
        setcookie("emailaddress", $_POST["email_address_name"]);
    }

    //validate email address
    if(isset($_POST['email_address_name'])) {
        if(empty($_POST['email_address_name'])) {
            $error_msg = "Email ID is required";
            header("location: ../admin/loginAdmin.php?code=1&error=$error_msg");
        }
        else if(!filter_var($_POST['email_address_name'], FILTER_VALIDATE_EMAIL)) {
            $error_msg = "Invalid email ID: Must contain valid domain";
            header("location: ../admin/loginAdmin.php?code=1&error=$error_msg");
        }
    }

    //validate username
    if(isset($_POST['holder_name_name'])) {
        if(empty($_POST['holder_name_name'])) {
            $error_msg = "Holder name is required";
            header("location: ../admin/loginAdmin.php?code=2&error=$error_msg");
        }
        else if(!preg_match("/^[A-Za-z]*$/", $_POST['holder_name_name'])) {
            $error_msg = "Invalid holder name: Must contain uppercase or lowercase letters only";
            header("location: ../admin/loginAdmin.php?code=2&error=$error_msg");
        }
    }

    if(empty($_POST['email_address_name']) || empty($_POST['holder_name_name']) || empty($_POST['user_pwd_name'])) {
        header('location: ../admin/loginAdmin.php?code=100');
    }
    
    if(empty($error_msg)) {
        $holdername = $_POST["holder_name_name"];
        $email = $_POST["email_address_name"];
        $password = $_POST["user_pwd_name"];
        
        // Check if the email exists
        $sql = "SELECT * FROM franchiseaccount WHERE email=? AND pwd=?";
        $stmt_check_email = $con->prepare($sql);
        $stmt_check_email->bind_param("ss", $email, $password);
        $stmt_check_email->execute();
        $result_check_email = $stmt_check_email->get_result(); 
        
        if($result_check_email->num_rows == 1) {
            // Account exists
            $_SESSION['holdername'] = $holdername;
            while($row = $result_check_email->fetch_assoc())
                $_SESSION['city'] = $row['city'];
            $_SESSION['loggedin_admin'] = "true";

            header("location: ../admin/loginAdmin.php?code=200");
        } 
        else {
            echo "<div class='alert alert-danger'>Account doesn't exist! You will be redirected to Login page soon.</div>";
            header("refresh:2, url=../admin/loginAdmin.php");
        }
    }    
?>