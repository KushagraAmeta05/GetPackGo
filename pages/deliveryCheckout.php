<?php
    // ob_start();
    $err=0;
    if(isset($_POST["Checkout"])) {
        $pickUpDate = $_POST["pickup_date"];
        $address = $_POST["address"];
        $phone = $_POST["phoneNumber"];
    }
    if(isset($_POST["Checkout"])) {
        setcookie("pickup_date",$pickUpDate, time()+3600, "/payment/", "localhost");
        setcookie("address", $address, time()+3600, "/payment/", "localhost");
        setcookie("phone", $phone, time()+3600, "/payment/", "localhost");

        // print_r($_POST);
    }

    if(empty($_POST['address']) || empty($_POST['phoneNumber'])) {
        echo "<div class='alert alert-danger'>Please fill in all the required fields.</div>";
        $err=1;
    }
    
    //validate city names
    if(isset($_POST['phoneNumber'])) {
        if(!preg_match("/^[0-9]{10}+$/", $_POST['phoneNumber'])) {
            echo "<div class='alert alert-danger'>Invalid city name: Must contain exactly 10 numbers only</div>";
            $err=1;
        }
    }

    if(isset($_POST["Checkout"]) && $_SERVER['REQUEST_METHOD'] == "POST" && $err==0) {
        // setcookie("address", $_POST['address']);
        // setcookie("pickup_date", $_POST['pickup_date']);
        // setcookie("phone", $_POST['phone']);

        // setcookie("pickup_date",$pickUpDate, time()+3600, "/payment/", "localhost");
        // setcookie("address", $address, time()+3600, "/payment/", "localhost");
        // setcookie("phone", $phone, time()+3600, "/payment/", "localhost");

        setcookie("pickup_date",$pickUpDate);
        setcookie("address", $address);
        setcookie("phoneNumber", $phone);
        // $_SESSION['delivery_form']['address'] = $_POST['address'];
        // $_SESSION['delivery_form']['pickup_date'] = $_POST['pickup_date'];
        // $_SESSION['delivery_form']['phone'] = $_POST['phone'];
        
        header("Location: paymentMethod.php");
    }
    // ob_end_flush();
?>

<?php
    include("menu.php");
    include("../dbm/connection.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>GetPackGo | Delivery Checkout</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <form method="GET" action="./paymentMethod.php">
                    <div class="form-group row">
                        <label for="pickup-date">Pick-up Date:</label>
                        <input type="date" id="pickup_date" name="pickup_date" class="form-control" required>
                    </div><br>
                    <div class="form-group row">
                        <label for="pickupAddress">Pickup Address:</label>
                        <input type="text" class="form-control" id="pickupAddress" name="address" value="<?php if(isset($_COOKIE['address'])) { echo $_COOKIE['address']; }  else {echo "";}?>" placeholder="Enter pickup address">
                    </div><br>
                    <div class="form-group row">
                        <label for="phoneNumber">Phone Number:</label>
                        <input type="text" class="form-control" id="phoneNumber" name="phoneNumber" value="<?php if(isset($_COOKIE['phone'])) { echo $_COOKIE['phone']; }  else {echo "";}?>" placeholder="Enter phone number">
                    </div><br>
                    <div class="form-group row">
                        <button type="submit" name="Checkout" value="Checkout" class="btn btn-primary">Checkout</button>
                    </div>
                </form>
            </div>
            <div class="col-md-6">
                <img src="../images/checkout.jpg" alt="Image" class="img-fluid">
            </div>
        </div>
    </div>
</body>
</html>