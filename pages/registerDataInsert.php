<?php
    session_start();
    include("../dbm/connection.php");
    include("./template.html");

    $error_msg = "";
    if (isset($_POST["Register"])) {
        setcookie("firstname", $_POST["first_name_name"]);
        setcookie("lastname", $_POST["last_name_name"]);
        setcookie("username", $_POST["username_name"]);
        setcookie("emailaddress", $_POST["email_address_name"]);
    }
    //validate first name
    if(isset($_POST['first_name_name'])) {
        if(empty($_POST['first_name_name'])) {
            $error_msg = "First name is required";
            header("location: ../admin/loginAdmin.php?code=1&error=$error_msg");
        }
        else if(!preg_match("/^[A-Za-z]*$/", $_POST['first_name_name'])) {
            $error_msg = "Invalid name: Must contain uppercase or lowercase letters only";
            header("location: ../admin/loginAdmin.php?code=1&error=$error_msg");
        }
    }

    //validate last name
    if(isset($_POST['last_name_name'])) {
        if(empty($_POST['last_name_name'])) {
            $error_msg = "Last name is required";
            header("location: ../admin/loginAdmin.php?code=2&error=$error_msg");
        }
        else if(!preg_match("/^[A-Za-z]*$/", $_POST['last_name_name'])) {
            $error_msg = "Invalid name: Must contain uppercase or lowercase letters only";
            header("location: ../admin/loginAdmin.php?code=2&error=$error_msg");
        }
    }

    //validate email address
    if(isset($_POST['email_address_name'])) {
        if(empty($_POST['email_address_name'])) {
            $error_msg = "Email ID is required";
            header("location: ../pages/register.php?code=3&error=$error_msg");
        }
        else if(!filter_var($_POST['email_address_name'], FILTER_VALIDATE_EMAIL)) {
            $error_msg = "Invalid email ID: Must contain valid domain";
            header("location: ../pages/register.php?code=3&error=$error_msg");
        }
    }

    //validate username
    if(isset($_POST['username_name'])) {
        if(empty($_POST['username_name'])) {
            $error_msg = "Username is required";
            header("location: ../pages/register.php?code=4&error=$error_msg");
        }
        else if(!preg_match("/^[A-Za-z0-9]*$/", $_POST['username_name'])) {
            $error_msg = "Invalid username: Must contain uppercase or lowercase letters, and numbers only";
            header("location: ../pages/register.php?code=4&error=$error_msg");
        }
        else if(strlen($_POST['username_name']) < 6) {
            $error_msg = "Invalid username: Must be atleast 6 characters long";
            header("location: ../pages/register.php?code=4&error=$error_msg");
        }
    }

    //validate password
    if(isset($_POST['user_pwd_name'])) {
        if(empty($_POST['user_pwd_name'])) {
            $error_msg = "Password is required";
            header("location: ../pages/register.php?code=5&error=$error_msg");
        }
        else if(strlen($_POST['user_pwd_name']) < 6) {
            $error_msg = "Invalid password: Must be atleast 6 characters long";
            header("location: ../pages/register.php?code=5&error=$error_msg");
        }
    }

    //validate confirm password
    if(isset($_POST['confirm_pwd_name'])) {
        if(empty($_POST['confirm_pwd_name'])) {
            $error_msg = "Confirm Password is required";
            header("location: ../pages/register.php?code=6&error=$error_msg");
        }
        else if(strcmp($_POST['confirm_pwd_name'], $_POST['user_pwd_name'])) {
            $error_msg = "Invalid confirm password: Doesn't match with above password";
            header("location: ../pages/register.php?code=6&error=$error_msg");
        }
    }

    if(empty($_POST['first_name_name']) || empty($_POST['last_name_name']) || empty($_POST['email_address_name']) || empty($_POST['username_name']) || empty($_POST['user_pwd_name']) || empty($_POST['confirm_pwd_name'])) {  
        header("location: ../pages/register.php?code=400");
    }

    if(empty($error_msg)) {
        $username = $_POST["username_name"];
        $firstname = $_POST["first_name_name"];
        $lastname = $_POST["last_name_name"];
        $email = $_POST["email_address_name"];
        $password = $_POST["user_pwd_name"];
        $stmt = $con->prepare("INSERT INTO useraccount(username, firstName, lastName, email, pwd) VALUES (?, ?, ?, ?, ?)");

        // Check if the email already exists
        $sql = "SELECT email FROM useraccount WHERE email=?";
        $stmt_check_email = $con->prepare($sql);
        $stmt_check_email->bind_param("s", $email);
        $stmt_check_email->execute();
        $result_check_email = $stmt_check_email->get_result();
        
        if($result_check_email->num_rows > 0) {
            // Account already exists
            header("location: ../pages/register.php?code=100");
        } 
        else {
            // Insert new user
            $stmt->bind_param("sssss", $username, $firstname, $lastname, $email, $password);
            $stmt->execute();

            setcookie("firstname","");
            setcookie("lastname", "");
            setcookie("username", "");
            setcookie("emailaddress", "");
            
            $_SESSION['username'] = $username;
            $_SESSION['useremail'] = $email;
            $_SESSION['loggedin'] = true;
            
            header("location: ../pages/register.php?code=200");
        }
    }
?>