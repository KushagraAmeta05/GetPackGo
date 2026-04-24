<?php require('template.html'); include('menu.php');?>
    <link rel="stylesheet" type="text/css" href="../css/register.css">

    <!--Register form-->
    <!-- <div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Register</h5>
                    <button type="button" class="btn-close nav-link" data-bs-dismiss="modal" aria-label="Close"></button>
                </div> -->
            
            <main class="my-form">
                <div class="modal-body">
                    <div class="card">
                        <div class="card-header text-center">
                            <h2>Register</h2>
                        </div>

                        <div class="card-body" id="registerFormCard" aria-hidden="false">
                            <form name="register_form" id="reg_form" method="POST" action="./registerDataInsert.php">
                                <div id="error">
                                    <?php
                                        if(isset($_GET['code'])) {
                                            if($_GET['code'] == 100)
                                                echo '<div class="alert alert-danger">Serious: Account already exists!</div>';
                                            else if($_GET['code'] == 200) {
                                                echo '<div class="alert alert-success">Yay! Registered successfully</div>';
                                                header('refresh: 2, url=../pages/');
                                            }
                                            else if($_GET['code'] == 400)
                                                echo '<div class="alert alert-danger">Oops, data missing!</div>';
                                        }
                                    ?>
                                </div>

                                <div class="form-group row">
                                    <label for="first_name" class="col-md-4 col-form-label text-md-right">First Name</label>
                                    <div class="col-md-6">
                                        <input type="text" id="first_name" class="form-control" name="first_name_name" value="<?php if(isset($_COOKIE['firstname'])) { echo $_COOKIE['firstname']; } else {echo "";}?>">
                                    </div>
                                    <span id="first_name_check">
                                        <?php
                                            if(isset($_GET['code'])) {
                                                if($_GET['code'] == 1) {
                                                    echo $_GET["error"];
                                                }
                                            }
                                        ?>
                                    </span>
                                </div>

                                <div class="form-group row">
                                    <label for="last_name" class="col-md-4 col-form-label text-md-right">Last Name</label>
                                    <div class="col-md-6">
                                        <input type="text" id="last_name" class="form-control" name="last_name_name" value="<?php if(isset($_COOKIE['lastname'])) { echo $_COOKIE['lastname']; } else {echo "";}?>">
                                    </div>
                                    <span id="last_name_check">
                                        <?php
                                            if(isset($_GET['code'])) {
                                                if($_GET['code'] == 2) {
                                                    echo $_GET["error"];
                                                }
                                            }
                                        ?>
                                    </span>
                                </div>

                                <div class="form-group row">
                                    <label for="email_address" class="col-md-4 col-form-label text-md-right">Email Address</label>
                                    <div class="col-md-6">
                                        <input type="text" id="email_address" class="form-control" name="email_address_name" value="<?php if(isset($_COOKIE['emailaddress'])) { echo $_COOKIE['emailaddress']; }  else {echo "";}?>">
                                    </div>
                                    <span id="email_address_check">
                                        <?php
                                            if(isset($_GET['code'])) {
                                                if($_GET['code'] == 3) {
                                                    echo $_GET["error"];
                                                }
                                            }
                                        ?>
                                    </span>
                                </div>

                                <div class="form-group row">
                                    <label for="user_name" class="col-md-4 col-form-label text-md-right">User Name</label>
                                    <div class="col-md-6">
                                        <input type="text" id="user_name" class="form-control" name="username_name" value="<?php if(isset($_COOKIE['username'])) { echo $_COOKIE['username']; }  else {echo "";}?>">
                                    </div>
                                    <span id="user_name_check">
                                        <?php
                                            if(isset($_GET['code'])) {
                                                if($_GET['code'] == 4) {
                                                    echo $_GET["error"];
                                                }
                                            }
                                        ?>
                                    </span>
                                </div>

                                <div class="form-group row">
                                    <label for="pwd" class="col-md-4 col-form-label text-md-right">Password</label>
                                    <div class="col-md-6">
                                        <input type="password" id="pwd" class="form-control" name="user_pwd_name">
                                    </div>
                                    <span id="pwd_check">
                                        <?php
                                            if(isset($_GET['code'])) {
                                                if($_GET['code'] == 5) {
                                                    echo $_GET["error"];
                                                }
                                            }
                                        ?>
                                    </span>
                                </div>

                                <div class="form-group row">
                                    <label for="confirm_pwd" class="col-md-4 col-form-label text-md-right">Confirm Password</label>
                                    <div class="col-md-6">
                                        <input type="password" id="confirm_pwd" class="form-control" name="confirm_pwd_name">
                                    </div>
                                    <span id="confirm_pwd_check">
                                        <?php
                                            if(isset($_GET['code'])) {
                                                if($_GET['code'] == 6) {
                                                    echo $_GET["error"];
                                                }
                                            }
                                        ?>
                                    </span>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-6 offset-md-4">
                                        <input type="submit" id="reg_btn" name="Register" value="Register" class="btn btn-primary">
                                    </div>
                                </div>
                            </form>
                        <!-- </div>
                    </div> -->
                </div>
            </div>
        </div>
    <!-- </div> -->

    <!-- <script type="text/javascript" src="./register.js"></script> -->
</body>
</html>