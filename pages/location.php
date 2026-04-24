<?php
  include("template.html");
  include("menu.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GetPackGo | Estimate Cost</title>
</head>
<body>
    <!-- <div class="container">
        <h1>Estimate Cost</h1>
        <form method="POST" action="">
            <div class="form-group">
                <label for="origin">Origin City:</label>
                <input type="text" class="form-control" id="origin" name="origin" required>
            </div>
            <div class="form-group">
                <label for="destination">Destination City:</label>
                <input type="text" class="form-control" id="destination" name="destination" required>
            </div>
            <div class="form-group">
                <label for="vehicle">Vehicle Type:</label>
                <select class="form-control" id="vehicle" name="vehicle" required>
                    <option value="minitruck">Mini Truck</option>
                    <option value="truck">Truck</option>
                    <option value="axle-truck">Axle Truck</option>
                </select>
            </div>
            <div class="form-group">
                <label for="itemsCount">Number of Items:</label>
                <input type="number" class="form-control" id="itemsCount" name="itemsCount" required>
            </div>
            <button type="submit" class="btn btn-primary" name="getEstimate">Get Estimate</button>
        </form>

        <
            if (isset($_POST['getEstimate'])) {
                $origin = $_POST['origin'];
                $destination = $_POST['destination'];
                $vehicle = $_POST['vehicle'];
                $itemsCount = $_POST['itemsCount'];

                $distance = getDistance($origin, $destination);
                $cost = calculateCost($distance, $vehicle, $itemsCount);

                if ($cost != -1) {
                    echo "<div class='alert alert-success mt-3'>The estimated cost of shifting {$itemsCount} items from {$origin} to {$destination} is {$cost} will take {$distance}km.</div>";
                } else {
                    echo "<div class='alert alert-danger mt-3'>Invalid vehicle type</div>";
                }
            }
        ?>
    </div> -->

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <img src="../images/ahmedabad.jpg" alt="Cover Image" class="img-fluid">
            </div>
            <div class="col-md-6">
                <h2>Estimate Cost</h2>
                <form method="POST" action="">
                    <div class="form-group row">
                        <label for="origin" class="col-sm-3 col-form-label">Origin City:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="origin" name="origin" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="destination" class="col-sm-3 col-form-label">Destination City:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="destination" name="destination" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="vehicle" class="col-sm-3 col-form-label">Vehicle Type:</label>
                        <div class="col-sm-9">
                            <select class="form-control" id="vehicle" name="vehicle" required>
                                <option value="minitruck">Mini Truck</option>
                                <option value="truck">Truck</option>
                                <option value="axle-truck">Axle Truck</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="itemsCount" class="col-sm-3 col-form-label">Number of Items:</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" id="itemsCount" name="itemsCount" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary" name="getEstimate">Get Estimate</button>
                        </div>
                    </div>
                </form>

                <?php
                    if (isset($_POST['getEstimate'])) {
                        $origin = $_POST['origin'];
                        $destination = $_POST['destination'];
                        $vehicle = $_POST['vehicle'];
                        $itemsCount = $_POST['itemsCount'];

                        $distance = getDistance($origin, $destination);
                        $cost = calculateCost($distance, $vehicle, $itemsCount);

                        if ($cost != -1) {
                            echo "<div class='alert alert-success mt-3'>The estimated cost of shifting {$itemsCount} items from {$origin} to {$destination} is ₹{$cost} will take {$distance} km.</div>";
                        } else {
                            echo "<div class='alert alert-danger mt-3'>Invalid vehicle type</div>";
                        }
                    }
                ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
<?php
    function getDistance($origin, $destination) {
        $origin = urlencode($origin);
        $destination = urlencode($destination);
        $apiKey = "dwwuxAb1LSwOVJSOeR0DBBb83azpniH5mZQuXiSPevvf9NOLOPrFpIQ2lIMgQCUj";
        $url = "https://api.distancematrix.ai/maps/api/distancematrix/json?origins={$origin}&destinations={$destination}&key={$apiKey}";

        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data['status'] == 'OK') {
            $distance = $data['rows'][0]['elements'][0]['distance']['value'];
            return $distance / 1000; // Convert meters to kilometers
        } else {
            return -1;
        }
    }
    
?>
<!-- create an estimation ui and backend for the user to get an estimate of the cost of shifting their household items from one city to another. The user should be able to select the city from which they want to shift and the city to which they want to shift. The user should also be able to enter the number of rooms in their house. The user should be able to get an estimate of the cost of shifting their household items from one city to another. The cost should be calculated based on the distance between the two cities and the number of rooms in the house. The cost of shifting one room is 5000. The cost of shifting the household items from one city to another is calculated as follows: cost = distance * 10 + number_of_rooms * 5000. The user should be able to get an estimate of the cost by clicking on the "Get Estimate" button. The user should be able to see the estimate of the cost on the same page. The user should be able to get the estimate of the cost of shifting their household items from one city to another. The cost should be calculated based on the distance between the two cities and the number of rooms in the house. The cost of shifting one room is 5000. The cost of shifting the household items from one city to another is calculated as follows: cost = distance * 10 + number_of_rooms * 5000. The user should be able to get an estimate of the cost by clicking on the "Get Estimate" button. The user should be able to see the estimate of the cost on the same page. The user should be able to get the estimate of the cost of shifting their household items from one city to another. The cost should be calculated based on the distance between the two cities and the number of rooms in the house. The cost of shifting one room is 5000. The cost of shifting the household items from one city to another is calculated as follows: cost = distance * 10 + number_of_rooms * 5000. The user should be able to get an estimate of the cost by clicking on the "Get Estimate" button. The user should be able to see the estimate of the cost on the same page. The user should be able to get the estimate of the cost of shifting their household items from one city to another. The cost should be calculated based on the distance between the two cities and the number of rooms in the house. The cost of shifting one room is 5000.
 -->


<?php
    if (isset($_POST['getEstimate'])) {
        $origin = $_POST['origin'];
        $destination = $_POST['destination'];
        $vehicle = $_POST['vehicle'];
        $itemsCount = $_POST['itemsCount'];

        $distance = getDistance($origin, $destination);
        $cost = calculateCost($distance, $vehicle, $itemsCount);
    }

    function calculateCost($distance, $vehicle, $itemsCount) {
        $costPerKm = 10;
        $cost = 0;

        switch ($vehicle) {
            case 'minitruck':
                $costPerItem = 500;
                $cost = $distance * $costPerKm + $costPerItem * $itemsCount;
                break;
            case 'truck':
                $costPerItem = 1000;
                $cost = $distance * $costPerKm + $costPerItem * $itemsCount;
                break;
            case 'axle-truck':
                $costPerItem = 1500;
                $cost = $distance * $costPerKm + $costPerItem * $itemsCount;
                break;
            default:
                $cost = -1; // Invalid vehicle
                break;
        }

        return $cost;
    }
?>



