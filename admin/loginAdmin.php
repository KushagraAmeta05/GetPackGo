<?php
    include('menuAdmin.php');

    if(isset($_SESSION['loggedin_admin'])) {
        header('location: ./index.php');
    }
?>

<!DOCTYPE html>
<head>
    <title>GetPackGo | Admin Login</title>
</head>
<body>
    <link rel="stylesheet" type="text/css" href="../css/register.css">
    
    <main class="my-form">
            <div class="card">
                <div class="card-header text-center">
                    <h2>Login</h2>
                </div>

                <div class="card-body" id="loginFormCard" aria-hidden="false">
                    <form name="login_form" id="login_form" method="POST" action="./loginDataCheckAdmin.php">
                        <div id="error">
                            <?php
                                if(isset($_GET['code'])) {
                                    if($_GET['code'] == 100)
                                        echo '<div class="alert alert-danger">Oops, data missing!</div>';
                                    else if($_GET['code'] == 200) {
                                        echo '<div class="alert alert-success">Logged In successfully</div>';
                                        header('refresh: 2, url=./index.php');
                                    }
                                }
                            ?>
                        </div>

                        <div class="form-group row">
                            <label for="email_address" class="col-md-4 col-form-label text-md-right">Email Address</label>
                            <div class="col-md-6">
                                <input type="text" id="email_address" class="form-control" name="email_address_name" value="<?php if(isset($_COOKIE['emailaddress'])) { echo $_COOKIE['emailaddress']; }  else {echo "";}?>">
                            </div>
                            <span id="email_address_check">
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
                            <label for="user_name" class="col-md-4 col-form-label text-md-right">Holder Name</label>
                            <div class="col-md-6">
                                <input type="text" id="user_name" class="form-control" name="holder_name_name" value="<?php if(isset($_COOKIE['holdername'])) { echo $_COOKIE['holdername']; }  else {echo "";}?>">
                            </div>
                            <span id="holder_name_check">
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
                            <label for="pwd" class="col-md-4 col-form-label text-md-right">Password</label>
                            <div class="col-md-6">
                                <input type="password" id="pwd" class="form-control" name="user_pwd_name">
                            </div>
                            <span id="pwd_check">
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
                            <div class="col-md-6 offset-md-4">
                                <input type="submit" id="login_btn" name="Login" value="Login" class="btn btn-primary">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
    </main>
</body>
</html>