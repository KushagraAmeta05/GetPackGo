<?php
    if (isset($_POST["EnterOTP"])) {
        include("../dbm/connection.php");
        $otpNum = $_POST["OTP"];

        $stmt = $con->prepare("SELECT `otpnum` FROM `otptable` WHERE `otpnum` = ?");
        $stmt->bind_param("s", $otpNum);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows == 1) {
            header("Location: ../pages/resetpwd.php");
        }
        else {
            echo "<script>alert('Invalid OTP!')</script>";
        }
    }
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
                <label for="OTP">OTP:</label>
                <input type="number" id="OTP" name="OTP">
            </div>
            <button type="submit" name="EnterOTP" value="EnterOTP">Enter</button>
        </form>
    </div>
</body>
</html> 