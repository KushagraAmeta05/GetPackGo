<?php
    session_start();
    include("../pages/template.html");
    include("../dbm/connection.php");
?>

<html>
<head>
    <title>GetPackGo | Payment</title>
    <link rel="stylesheet" src="../css/pay_method.php">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12 mt-4">
                <div class="card p-3">
                    <p class="mb-0 fw-bold h4">Payment Methods</p>
                </div>
            </div>
            <div class="col-12">
                <div class="card p-3">
                    <div class="card-body border p-0">
                        <p>
                            <a class="btn btn-primary w-100 h-100 d-flex align-items-center justify-content-between"
                                data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="true"
                                aria-controls="collapseExample">
                                <span class="fw-bold">COP (Cash On Pick-Up)</span>
                                <span class="">
                                    <span class="fab fa-cc-amex"></span>
                                    <span class="fab fa-cc-mastercard"></span>
                                    <span class="fab fa-cc-discover"></span>
                                </span>
                            </a>
                        </p>
                        <div class="collapse p-3 pt-0" id="collapseExample">
                            <div class="row">
                                <div class="col-8">
                                    <p class="h4 mb-0">Summary</p>
                                    <p class="mb-0"><span class="fw-bold">From:</span>
                                    <span class="c-green"><?php if(isset($_COOKIE['origin'])) {echo $_COOKIE['origin'];} else {echo "From City";}?></span></p>
                                    <p class="mb-0"><span class="fw-bold">To:</span>
                                    <span class="c-green"><?php if(isset($_COOKIE['destination'])) {echo $_COOKIE['destination'];} else {echo "To City";}?></span></p>
                                    <p class="mb-0"><span class="fw-bold">Amount:</span>
                                    <span class="c-green">₹<?php if(isset($_COOKIE['delivery_cost'])) {echo $_COOKIE['delivery_cost'];} else {echo "Cost";}?></span></p>
                                    <p class="mb-0"><img src=""></p>
                                </div>
                            </div><br>
                            <div class="col-md-6">
                                <form action="" method="POST" class="form">
                                    <button type="submit" id="pay_cop" name="paycop" value="paycop" class="btn btn-primary">Pay COP</button>
                                </form>   
                            </div>
                        </div>

                        
                    </div>
                    <div class="card-body border p-0">
                        <p>
                            <a class="btn btn-primary w-100 h-100 d-flex align-items-center justify-content-between"
                                data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="true"
                                aria-controls="collapseExample">
                                <span class="fw-bold">UPI (Unified Payments Gateway)</span>
                                <span class="fab fa-cc-paypal">
                                </span>
                            </a>
                        </p>
                        <div class="collapse show p-3 pt-0" id="collapseExample">
                            <div class="row">
                                <div class="col-lg-5 mb-lg-0 mb-3">
                                    <p class="h4 mb-0">Summary</p>
                                    <p class="mb-0"><span class="fw-bold">From:</span>
                                    <span class="c-green"><?php if(isset($_COOKIE['origin'])) {echo $_COOKIE['origin'];} else {echo "From City";}?></span>
                                    </p>
                                    <p class="mb-0"><span class="fw-bold">To:</span>
                                    <span class="c-green"><?php if(isset($_COOKIE['destination'])) {echo $_COOKIE['destination'];} else {echo "To City";}?></span>
                                    </p>
                                    <p class="mb-0">
                                        <span class="fw-bold">Amount:</span>
                                        <span class="c-green">₹<?php if(isset($_COOKIE['delivery_cost'])) {echo $_COOKIE['delivery_cost'];} else {echo "Cost";}?></span>
                                    </p>
                                    <p class="mb-0">Thank you for making a purchase with us!</p>
                                </div><br>
                                <div class="col-md-6">
                                    <span>QR Code:</span><br>
                                    <form action="" method="POST" class="form">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form__div">
                                                    <label for="" class="form__label">Reference Number</label>
                                                    <input type="text" class="form-control" placeholder=" " name="upi_ref_no">
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" id="pay_upi" name="payupi" value="payupi" class="btn btn-primary">Pay through UPI</button>
                                    </form>
                                </div><br>
                                
                                <!-- <div class="col-lg-7">
                                    <form action="" class="form">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form__div">
                                                    <input type="text" class="form-control" placeholder=" ">
                                                    <label for="" class="form__label">Card Number</label>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="form__div">
                                                    <input type="text" class="form-control" placeholder=" ">
                                                    <label for="" class="form__label">MM / YY</label>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="form__div">
                                                    <input type="password" class="form-control" placeholder=" ">
                                                    <label for="" class="form__label">CVV</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form__div">
                                                    <input type="text" class="form-control" placeholder=" ">
                                                    <label for="" class="form__label">Name (as on card)</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="btn btn-primary w-100">Submit</div>
                                            </div>
                                        </div>
                                    </form>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
    $useremail = $_SESSION['useremail'];

    $sql = "SELECT userid FROM useraccount WHERE email=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $useremail);

    $stmt->execute();

    $result = $stmt->get_result();
    if($result->num_rows == 1) {
        while($row = $result->fetch_assoc())
            $userid = $row["userid"];
    }

    // Insert data into the deliverypayment table
    $originCity = $_COOKIE['origin'];
    $destCity = $_COOKIE['destination'];
    $address = $_GET['address'];

    $pickUpDate = $_GET['pickup_date'];
    settype($pickUpDate, "int");
    $pickDownDate = date("y-m-d", strtotime($pickUpDate));

    $phone = $_GET['phoneNumber'];
    settype($amount, "float");
    $amount = $_COOKIE['delivery_cost'];

    if (isset($_POST['paycop']) === 'paycop') {
        $paymentOption = 'cop';
        $upiRefNo = "";
        settype($upiRefNo, "int");
        $paid = 'no';

        $sql = "INSERT INTO deliverypayment (userid, payment_option, upi_ref_no, paid, origin_city, dest_city, pickup_date, amount, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("isisssids", $userid, $paymentOption, $upiRefNo, $paid, $originCity, $destCity, $pickUpDate, $amount, $address);

        $stmt->execute();

        echo "<div class='alert alert-success'>Delivery time booked successfully</div>";
        header("refresh:2, url='../pages/'");

        $con->close();
    } 
    elseif ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['payupi'])) {
        $paymentOption = 'upi';
        settype($upiRefNo, "int");
        $upiRefNo = $_POST['upi_ref_no'];
        $paid = 'yes';

        $sql = "INSERT INTO deliverypayment (userid, payment_option, upi_ref_no, paid, origin_city, dest_city, pickup_date, amount, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("isisssids", $userid, $paymentOption, $upiRefNo, $paid, $originCity, $destCity, $pickUpDate, $amount, $address);

        $stmt->execute();

        $sql = "UPDATE useraccount SET phone=? WHERE email=?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ss", $phone, $useremail);

        $stmt->execute();

        echo "<div class='alert alert-success'>Delivery time booked successfully</div>";
        // header("refresh:2, url='../pages/'");

        $con->close();
    }
    else {
        echo "<div class='alert alert-danger'>Oops! Something went wrong on our side.</div>";
    }
?>