<?php
  error_reporting(E_ERROR | E_PARSE);
  include("menu.php");
  include("../dbm/connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GetPackGo | Delivery</title>
</head>

<body>
  <div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="../images/delivery_boy.jpg" alt="Cover Image" class="img-fluid">
        </div>
        <div class="col-md-6">
          <h2>Package Delivery Service</h2>
          <form action="citycheck.php" method="POST">
            <div class="form-group row">
              <?php
                $sql = "SELECT city FROM franchiseaccount ORDER BY city";
                $result = $con->query($sql);
              ?>

              <label for="origin">Origin City:</label>
              <select id="origin" name="origin" class="form-control" required>
                <?php while ($row = $result->fetch_assoc()) { ?>
                  <option value="<?php echo $row['city']; ?>"><?php echo $row['city']; ?></option>
                <?php } ?>
              </select>
            </div><br>

            <div class="form-group row">
              <label for="destination">Destination City:</label>
              <input type="text" id="destination" name="destination" value="<?php if(isset($_COOKIE['destcity'])) {echo $_COOKIE['destcity'];} ?>" class="form-control" required>
            </div><br>

            

            <div class="form-group row">
                <div class="col-md-2">
                  <button type="submit" class="btn btn-primary" name="Submit" value="Submit">Submit</button>
                </div>
                <div class="col-md-6">
                  <a href="./deliveryCheckout.php" class="btn btn-danger" name="Book" value="Book">Send Delivery</a>
                </div>
            </div>
          </form>
        </div>
      </div>
    </div>
</body>
</html>

<?php
  if(isset($_GET['error'])) {
    if($_GET['error'] == 100) {
      echo "<div class='alert alert-danger mt-3 alert-dismissible fade show'>Error: Unable to calculate the distance. Please try again later.</div>";
    }
    else if($_GET['error'] == 200) {
      echo "<div class='alert alert-danger alert-dismissible fade show'>Invalid city name: Must contain uppercase or lowercase letters only</div>";
    }
    else if($_GET['error'] == 300) {
      echo "<div class='alert alert-danger alert-dismissible fade show'>City name is required.</div>";
    }
    else if($_GET['error'] == 0) {
      echo "<div class='alert alert-success mt-3 alert-dismissible fade show'>Estimated cost of package delivery: ₹" . number_format($_COOKIE['delivery_cost'], 2) . "</div>";
    }
  }
?>
