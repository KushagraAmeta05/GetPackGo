<?php
    include("./menuAdmin.php");
    if ($_SESSION["loggedin_admin"] != "true") {
        header("location: ./loginAdmin.php");
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>GetPackGo | Admin Dashboard</title>
    <style>
        .sidebar {
            background-color: #0C2D57;
            color: #EFECEC;
            padding: 20px;
        }
        .content {
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 sidebar">
                <h4><?php if(isset($_SESSION['holdername'])) {echo $_SESSION['holdername'];} else {echo "Admin name";} ?></h4>
                <p><?php if(isset($_SESSION['city'])) {echo $_SESSION['city'];} else {echo "Branch Office City";} ?></p>
            </div>
            <div class="col-md-9 content">
                <h2>Delivery Info</h2>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Del ID</th>
                            <th>Payment Option</th>
                            <th>UPI Ref. No.</th>
                            <th>Paid</th>
                            <th>Origin City</th>
                            <th>Destination City</th>
                            <th>Pickup Date</th>
                            <th>Amount</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include("../dbm/connection.php");

                        $sql = "SELECT * FROM deliverypayment";
                        $result = $con->query($sql);

                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['del_id'] . "</td>";
                            echo "<td>" . $row['payment_option'] . "</td>";
                            echo "<td>" . $row['upi_ref_no'] . "</td>";
                            echo "<td>" . $row['paid'] . "</td>";
                            echo "<td>" . $row['origin_city'] . "</td>";
                            echo "<td>" . $row['dest_city'] . "</td>";
                            echo "<td>" . $row['pickup_date'] . "</td>";
                            echo "<td>" . $row['amount'] . "</td>";
                            echo "</tr>";
                        }

                        $con->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>


<!--
foreign key query:
-------------------------
ALTER TABLE getpackgo.userdelivery
ADD CONSTRAINT userid_foreign
FOREIGN KEY (userid) REFERENCES useraccount(userid)
ON DELETE CASCADE
-->