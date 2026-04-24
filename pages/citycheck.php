<?php
//   ob_start();
  $err=0;
  if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST["Submit"])) {
      setcookie("destcity", $_POST["destination"]);
  }
  
  if(empty($_POST['origin']) || empty($_POST['destination'])) {
    header("Location: delivery.php?error=300");
  }

  //validate city names
  if(isset($_POST['origin']) && isset($_POST['destination'])) {
    if(!preg_match("/^[A-Za-z]*$/", $_POST['destination'])) {
        setcookie("destcity", "");
        // $err=1;
        header("Location: delivery.php?error=200");
    }
  }
//   ob_end_flush();
  if($_SERVER['REQUEST_METHOD'] == "POST" && $err==0) {
    $origin = $_POST["origin"];
    $destination = $_POST["destination"];
    
    $apiKey = "dwwuxAb1LSwOVJSOeR0DBBb83azpniH5mZQuXiSPevvf9NOLOPrFpIQ2lIMgQCUj";
    $url = "https://api.distancematrix.ai/maps/api/distancematrix/json?origins=".urlencode($origin)."&destinations=".urlencode($destination)."&key=".$apiKey;

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if ($data["status"] == "OK") {
        $distance = $data["rows"][0]["elements"][0]["distance"]["value"];

        $costPerKilometer = 1;
        $cost = $distance / 1000 * $costPerKilometer;

        $_SESSION['delivery_form']['delivery_cost'] = $cost;
        $_SESSION['delivery_form']['origin'] = $origin;
        $_SESSION['delivery_form']['destination'] = $destination;

        setcookie("delivery_cost", $cost);
        setcookie("origin", $origin);
        setcookie("destination", $destination);

        header("Location: delivery.php?error=0");

        // echo "<div class='alert alert-success mt-3 alert-dismissible fade show'>Estimated cost of package delivery: ₹" . number_format($cost, 2) . "</div>";
    } 
    else {
        header("Location: delivery.php?error=100");
    }
}
?>