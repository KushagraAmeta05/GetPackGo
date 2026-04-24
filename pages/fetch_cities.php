<?php
    include("../dbm/connection.php");
    
    $sqlquery = "SELECT city FROM franchiseaccount ORDER BY city;";
    $result = $con->query($sqlquery);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $cityNames[] = $row["city"];
        }
    } else {
        $cityNames[] = "No city found";
    }

    echo $cityNames;
?>