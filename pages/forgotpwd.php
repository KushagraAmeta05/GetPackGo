<?php
    session_start();
    include("./template.html");

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require '../phpmailer/src/Exception.php';
    require '../phpmailer/src/PHPMailer.php';
    require '../phpmailer/src/SMTP.php';

    if(isset($_POST["ResetPwd"])) {
        include("../dbm/connection.php");

        $_SESSION["email"] = $_POST["email"]; 

        // require 'vendor/autoload.php';

        $mail = new PHPMailer(true);
        $email = $_POST["email"];

        $result = $con->query("SELECT userid FROM useraccount WHERE email = '$email';");
        if($result->num_rows <= 0) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Account does not exist with this email!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
        }
        else {
            try {
                    //Server settings
                    $gen_otp = rand(100000,999999);

                    $mail->isSMTP();                                           
                    $mail->Host       = 'smtp.gmail.com';                   
                    $mail->SMTPAuth   = true;                               
                    $mail->Username   = 'dashinga828180@gmail.com';                  
                    $mail->Password   = 'keiihotcocshyhje';                               
                    $mail->SMTPSecure = 'ssl';            
                    $mail->Port       = 465;
                    $mail->setFrom('dashinga828180@gmail.com', 'GetPackGo');
                    $mail->addAddress("$email");   
                    $mail->isHTML(true);   
                    $mail->Subject = 'Here is your OTP from GetPackGo';
                    $mail->Body    = '<body style="font-family: Arial, sans-serif;">

                        <div style="max-width: 600px; margin: 0 auto; padding: 20px; background-color: #EFECEC; border: 1px solid #ddd;">
                            <h2 style="color: #333;">Change Your Password</h2>
                            <p style="color: #555;">Dear <?php echo $_SESSION["username"];?>,</p>
                            <p style="color: #555;">We have received a request to change your password. To proceed, enter below given OTP in website form: </p>
                            <p style="text-align: center; margin-top: 30px;">
                                <!--<button onclick="{console.log(aa);}"><a href="localhost:8090/getPackGo/pages/resetpwd.php" style="display: inline-block; padding: 10px 20px; background-color: #0C2D57; color: #fff; text-decoration: none; border-radius: 5px;">Change Password</a></button>-->
                                '. $gen_otp .'
                            </p>
                            <p style="color: #555;">If you did not request this change, you can ignore this email.</p>
                            <p style="color: #555;">Thank you,<br>GetPackGo</p>
                        </div>

                    </body>';
                    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

                    $mail->send();
                    echo "<script>alert('Message has been sent')</script>";

                    $isexp = 0;
                    $timestamp = time();

                    $userid = $con->query("SELECT userid FROM useraccount WHERE email='$email';")->fetch_assoc()["userid"];
                    $sql = "INSERT INTO `otptable` (`acc_userid`, `otpnum`, `isexp`, `times`) VALUES ('$userid', '$gen_otp', '$isexp', '$timestamp')";
                    $con->query($sql);

                    header("location: ./verifyOtp.php");
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            }
        }

        // if (isset($_POST["email"]) && isset($_POST["OTP"]) && ($_POST["OTP"] != "")) {
        //     $otpNum = $_POST["OTP"];
        //     $email = $_POST["email"];

        //     $stmt = $con->prepare("SELECT `otpnum` FROM `otptable` WHERE `otpnum` = ?");
        //     $stmt->bind_param("s", $otpNum);
        //     $stmt->execute();
        //     $result = $stmt->get_result();

        //     if($result->num_rows == 1) {
        //         $stmt = $con->prepare("DELETE FROM `otptable` WHERE `acc_userid` = (SELECT `userid` FROM `useraccount` WHERE `email` = ?)");
        //         $stmt->bind_param("s", $email);
        //         $stmt->execute();
        //         header("Location: ../pages/resetpwd.php");
        //     }
        //     else {
        //         echo "<script>alert('Invalid OTP!')</script>";
        //     }
        // }
        // else {
        //     echo "<script>alert('Please enter email and OTP to continue.')</script>";
        // }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GetPackGo | Password Recovery</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 400px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
        }

        input[type="email"], input[type="number"] {
            width: 100%;
            padding: 10px 0 10px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #0C2D57;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #FC6736;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Recovery</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit" name="ResetPwd" value="ResetPwd">Reset Password</button>
        </form>
    </div>
</body>
</html>