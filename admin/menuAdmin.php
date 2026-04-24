<?php
  session_start();
  require('../pages/template.html');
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
        <a class="navbar-brand img-fluid" href="../admin">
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
            <a class="nav-link px-3" aria-current="page" href="../admin/" style="font-size: 20px;">Home</a>
            <?php
              if (isset($_SESSION['loggedin_admin']) && $_SESSION['loggedin_admin']==true && !empty($_SESSION['holdername'])) {
                echo '<div class="dropdown">
                        <a class="nav-link px-3 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 20px; cursor: pointer;">
                          '.$_SESSION["holdername"].'
                        </a>
                      
                        <ul class="dropdown-menu">
                          <li><a class="dropdown-item" style="transition: background-color 2.5s; background-color: #EFECEC; font-size: 16px; cursor: pointer;" href="./logoutAdmin.php">Logout</a></li>
                        </ul>
                      </div>';
              }
              else {
                echo '<a href="../admin/loginAdmin.php" class="nav-link px-3" style="font-size: 20px;">Login</a>';
              }
            ?>
          </div>
        </div>
      </div>
    </nav>

    <!-- <script type="text/javascript" src="../pages/register.js"></script> -->
  </body>
</html>
