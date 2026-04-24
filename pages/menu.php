<?php
  session_start();
  require('./template.html');
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="stylesheet" href="../css/menu.css" />
  </head>

  <body>
    <!-- menu bar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary" style="background-color: #efecec!important;">
      <div class="container-fluid">
        <a class="navbar-brand img-fluid" href="../pages">
          <img src="../images/logo_short.png" style="mix-blend-mode: multiply;" alt="Bootstrap" height="80" />
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNavAltMarkup"
          aria-controls="navbarNavAltMarkup"
          aria-expanded="false"
          aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div
          class="collapse navbar-collapse justify-content-end"
          id="navbarNavAltMarkup">
          <div class="navbar-nav mx-2">
            <a class="nav-link px-3" aria-current="page" href="../pages/" style="font-size: 20px;">Home</a>
            <a class="nav-link px-3" href="./location.php" style="font-size: 20px;">Shifting</a>
            <a class="nav-link px-3" href="./delivery.php" style="font-size: 20px;">Delivery</a>
            <a class="nav-link px-3" href="./contactUs.php" style="font-size: 20px;">Contact Us</a>
            <?php
              if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']==true && !empty($_SESSION['username'])) {
                echo '<div class="dropdown">
                        <a class="nav-link px-3 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 20px; cursor: pointer;">
                          '.$_SESSION["username"].'
                        </a>
                      
                        <ul class="dropdown-menu">
                          <li><a class="dropdown-item" style="transition: background-color 2.5s; background-color: #EFECEC; font-size: 16px; cursor: pointer;" href="./logout.php">Logout</a></li>
                        </ul>
                      </div>';
              }
              else {
                echo '<button class="nav-link text-start px-3" data-bs-toggle="modal" data-bs-target="#loginModal" style="font-size: 20px;">Login</button>';
                echo '<a class="nav-link px-3" href="./register.php" style="font-size: 20px;">Register</a>';
              }
            ?>
          </div>
        </div>
      </div>
    </nav>

    <?php
      include './login.php';
    ?>

    <!-- <script type="text/javascript" src="../pages/register.js"></script> -->
  </body>
</html>
