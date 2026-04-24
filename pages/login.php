<?php require('template.html'); ?>
    <link rel="stylesheet" type="text/css" href="../css/register.css">

    <!--Login form-->
    <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                    <button type="button" class="btn-close nav-link" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
    <!-- <main class="my-form"> -->
                <div class="modal-body">
                    <!-- <div class="card">
                        <div class="card-header text-center">
                            <button type="button" class="btn btn-primary active" data-bs-toggle="button" autocomplete="off" aria-pressed="true">Login</button>
                            <button type="button" class="btn btn-primary" disabled data-bs-toggle="button" autocomplete="off">Register</button>
                        </div>

                        <div class="card-body"> -->
                            <form name="login_form" id="log_form" method="POST">
                                <div id="error"></div>

                                <div class="form-group row">
                                    <label for="email_address" class="col-md-4 col-form-label text-md-right">Email Address</label>
                                    <div class="col-md-6">
                                        <input type="text" id="login_email_address" class="form-control" name="email_address_name">
                                    </div>
                                    <span id="email_address_check">
                                        <?php
                                            //validate email id
                                            if(empty($_POST['email_address_name']))
                                                $error_msg['email_address_name'] = "Email ID is required";

                                            if(isset($_POST['email_address_name'])) {
                                                if(!filter_var($_POST['email_address_name'], FILTER_VALIDATE_EMAIL))
                                                    $error_msg['email_address_name'] = "Invalid email ID: Must contain valid domain";
                                                else
                                                    $error_msg['email_address_name'] = "";
                                            }

                                            echo $error_msg['email_address_name'];
                                        ?>
                                    </span>
                                </div>

                                <div class="form-group row">
                                    <label for="user_name" class="col-md-4 col-form-label text-md-right">User Name</label>
                                    <div class="col-md-6">
                                        <input type="text" id="login_user_name" class="form-control" name="username_name">
                                    </div>
                                    <span id="user_name_check">
                                        <?php
                                            //validate username
                                            if(empty($_POST['username_name']))
                                                $error_msg['username_name'] = "Username is required";

                                            if(isset($_POST['email_address_name'])) {
                                                if(!preg_match("/^[A-Za-z0-9]*$/", $_POST['username_name']))
                                                    $error_msg['username_name'] = "Invalid username: Must contain uppercase or lowercase letters, and numbers only";
                                                else if(strlen($_POST['username_name']) < 6)
                                                    $error_msg['username_name'] = "Invalid username: Must be atleast 6 characters long";
                                                else
                                                    $error_msg['username_name'] = "";
                                            }

                                            echo $error_msg['username_name'];
                                        ?>
                                    </span>
                                </div>

                                <div class="form-group row">
                                    <label for="pwd" class="col-md-4 col-form-label text-md-right">Password</label>
                                    <div class="col-md-6">
                                        <input type="password" id="login_pwd" class="form-control" name="user_pwd_name">
                                    </div>
                                    <span id="pwd_check">
                                        <?php
                                            //validate password
                                            if(empty($_POST['user_pwd_name']))
                                                $error_msg['user_pwd_name'] = "Password is required";

                                            if(isset($_POST['email_address_name'])) {
                                                if(strlen($_POST['user_pwd_name']) < 6)
                                                    $error_msg['user_pwd_name'] = "Invalid password: Must be atleast 6 characters long";
                                                else
                                                    $error_msg['user_pwd_name'] = "";
                                            }

                                            echo $error_msg['user_pwd_name'];
                                        ?>
                                    </span>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-6 offset-md-4">
                                        <input type="submit" id="login_btn" name="Login" value="Login" class="btn btn-primary"></input>
                                    </div>
                                </div>
                            </form>

                            <div class="form-group row">
                                <div class="col-md-6 offset-md-4">
                                    <a href="./forgotpwd.php" class="link" style="color: #0C2D57;">Forgot Password?</a>
                                </div>
                            </div>
                        <!-- </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>

    <!-- <script type="text/javascript" src="./register.js"></script> -->
    <script> 
        $(document).ready(function () { 
            $("#login_btn").click(function(event) {
                event.preventDefault();

                //const form = document.my_form;
                var user_name = document.getElementById("login_user_name").value;
                var email_address = document.getElementById("login_email_address").value;
                var pwd = document.getElementById("login_pwd").value;

                $.ajax({
                    type: "POST",
                    url: "./loginDataCheck.php",
                    data: {user_name:user_name, email_address:email_address, pwd:pwd},
                    beforeSend: function() {
                        //$("#error").attr("aria-hidden", "true");
                        $("#login_btn").html("<span class='bi bi-arrow-repeat'></span>   loading...");
                    },
                    success: function(response) {
                        if(response == true) {
                            //document.getElementById("#error").style.color = "green";
                            // $("#registerModal").fadeOut();
                            $("#log_form").replaceWith("<div class='alert alert-success'>Welcome Again!</div>");
                            setTimeout(() => {
                                window.location.href('../pages/');
                            }, 3000);
                        }
                        else if(response == "notfound") {
                            $("#error").append("<div class='alert alert-danger'>Account not found!</div>");
                        }
                        else{
                            $("#error").text("Something went wrong on our side!");
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>