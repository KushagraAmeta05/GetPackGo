<?php
  require('template.html');
  require('menu.php');

  // echo $_SESSION['useremail'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GetPackGo - Home</title>
    <style>
      html{
        overflow-x: hidden;
      }
    </style>
</head>

<body>
    <div class="container-fluid my-4">
      <!--header_div-->
      <div class="row text-center">
        <div class="row">
          <h3 class="p-2 m-2">We welcome you at GetPackGo</h3>
          <p class="lead" style="margin: 0px!important;">A one stop platform that provides you all the necessary services</p>
          <p class="lead">for packing and shifting your household</p>
        </div>
        
        <div class="row">
          <img class="img-fluid" src="../images/header.jpg">
        </div>
      </div>

      <!--location-list_div-->
      <div class="row text-white p-4 mt-4" style="background-color: #0C2D57;">
        <div class="row text-center p-2">
          <h3 class="mb-0 pb-2">Select where you want to move</h3>
        </div>
        <div class="row mt-2">
          <div class="col">
            <div class="card mb-3" style="background-color: #EFECEC;">
              <img src="../images/carousel_1.jpg" class="card-img-top img-fluid" alt="withinCity">
              <div class="card-body">
                <h5 class="card-title">Within city</h5>
                <p class="card-text">We make exchanging and returning simple.</p>
                <a href="location.php" class="btn text-white" style="background-color: #FC6736;">Choose</a>
              </div>
            </div>
          </div>
          <div class="col mb-3">
            <div class="card" style="background-color: #EFECEC;">
              <img src="../images/carousel_2.jpg" class="card-img-top img-fluid" alt="withinState">
              <div class="card-body">
                <h5 class="card-title">Within state</h5>
                <p class="card-text">Hassle free shifting to a different city.</p>
                <a href="location.php" class="btn text-white" style="background-color: #FC6736;">Choose</a>
              </div>
            </div>
          </div>
          <div class="col mb-3">
            <div class="card" style="background-color: #EFECEC;">
              <img src="../images/carousel_3.jpg" class="card-img-top img-fluid" alt="panIndia">
              <div class="card-body">
                <h5 class="card-title">Pan India</h5>
                <p class="card-text">We got you covered at India level delivery services.</p>
                <a href="location.php" class="btn text-white" style="background-color: #FC6736;">Choose</a>
              </div>
            </div>
          </div>
        </div>

        <!--div class="row justify-content-center">
          <div class="col">
            <div class="row w-responsive">
              <div class="col text-center">
                <span style="font-size: 50px;"><i class="fa-solid fa-truck-fast"></i></span>
              </div>
              <div class="col p-2">
                <div class="row">
                  <h5>Within city</h5>
                </div>
                <div class="row" style="font-size: 16px;">
                  <p>We make exchanging and returning simple.</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="row w-responsive">
              <div class="col text-center">
                <span style="font-size: 50px;"><i class="fa-solid fa-city"></i></i></span>
              </div>
              <div class="col p-2">
                <div class="row">
                  <h5>Within state</h5>
                </div>
                <div class="row" style="font-size: 16px;">
                  <p>Hassle free shifting to a different city.</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="row w-responsive">
              <div class="col text-center">
                <span style="font-size: 50px;"><i class="fa-solid fa-map"></i></span>
              </div>
              <div class="col p-2">
                <div class="row">
                  <h5>Pan India</h5>
                </div>
                <div class="row" style="font-size: 16px;">
                  <p>We got you covered at India level shifting services.</p>
                </div>
              </div>
            </div>
          </div>
        </div-->
      </div>  
    </div>

    <!--service-list_div-->
    <div class="row p-4 mt-4">
      <div class="row text-center p-2">
        <h3>Our services</h3>
        <p class="lead" style="margin: 0px!important;">GetPackGo offers you best services for shifting households and even package delivery</p>
        <p class="lead">These are our on par services</p>
      </div>
      <div class="row justify-content-center p-2 m-3 mt-0">
        <div class="col">
          <div class="row w-responsive">
            <span style="font-size: 80px;"><i class="bi bi-buildings"></i></span>
          </div>
          <div class="row">
            <h5>Office Shifting</h5>
            <p class="lead" style="font-size: 1rem;margin: 0px!important;">Want to shift your office space? We are here to help.</p>
            <p class="lead" style="font-size: 1rem;">We ensure to relocate all your corporate stuff smoothly.</p>
          </div>
        </div>
        <div class="col">
          <div class="row w-responsive">
            <span style="font-size: 80px;"><i class="bi bi-house"></i></span>
          </div>
          <div class="row">
            <h5>Home shifting</h5>
            <p class="lead" style="font-size: 1rem;margin: 0px!important;">We are aimed at providing best house shifting service.</p>
            <p class="lead" style="font-size: 1rem;">Our army of helpers are dedicated at giving you hassle free experience during relocation.</p>
          </div>
        </div>
        <div class="col">
          <div class="row w-responsive">
            <span style="font-size: 80px;"><i class="bi bi-truck"></i></span>
          </div>
          <div class="row">
            <h5>Package Delivery</h5>
            <p class="lead" style="font-size: 1rem;margin: 0px!important;">We also provide delivery services PAN Inia.</p>
            <p class="lead" style="font-size: 1rem;">Delivery is taken care off by our entrusted partners.</p>
          </div>
        </div>
      </div>  
    </div>

    <!--div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-pause="hover">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
            <div class="row">
                    <div class="col px-0">
                        <img src="../images/carousel_1.jpg" class="d-block w-100 img-fluid" alt="f_first_img">
                    </div>
                    <div class="col px-0">
                        <img src="../images/carousel_2.jpg" class="d-block w-100 img-fluid" alt="f_second_img">
                    </div>
                </div>
                <div class="carousel-caption d-none d-md-block">
                    <h5>First slide label</h5>
                    <p>Some representative placeholder content for the first slide.</p>
                </div>
            </div>
            <div class="carousel-item">
                <div class="row">
                    <div class="col px-0">
                        <img src="../images/carousel_3.jpg" class="d-block w-100 img-fluid" alt="s_first_img">
                    </div>
                    <div class="col px-0">
                        <img src="../images/carousel_2.jpg" class="d-block w-100 img-fluid" alt="s_second_img">
                    </div>
                </div>
                <div class="carousel-caption d-none d-md-block">
                    <h5>First slide label</h5>
                    <p>Some representative placeholder content for the first slide.</p>
                </div>
            </div>
            <div class="carousel-item">
            <div class="row">
                    <div class="col px-0">
                        <img src="../images/carousel_1.jpg" class="d-block w-100 img-fluid" alt="t_first_img">
                    </div>
                    <div class="col px-0">
                        <img src="../images/carousel_3.jpg" class="d-block w-100 img-fluid" alt="t_second_img">
                    </div>
                </div>
                <div class="carousel-caption d-none d-md-block">
                    <h5>First slide label</h5>
                    <p>Some representative placeholder content for the first slide.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div-->

    <!--div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-5 m-5 p-5 shadow rounded">
          <div class="row">
            <p>Choose Location</p>
          </div>
          <div class="row">
            <div class="col text-center shadow rounded mx-2 p-3">
              <div class="row text-center">
                <span class="text-default" style="font-size: 50px; "><i class="fa-solid fa-truck-moving"></i></span>
              </div>
              <div class="row text-center">
                <p>Trucks</p>
              </div>
            </div>
            <div class="col text-center shadow rounded mx-2 p-3">
                <div class="row text-center">
                  <span class="text-default" style="font-size: 50px; "><i class="fa-solid fa-truck-moving"></i></span>
                </div>
                <div class="row text-center">
                  <p>Trucks</p>
                </div>
              </div>
              <div class="col text-center shadow rounded mx-2 p-3">
                <div class="row text-center">
                  <span class="text-default" style="font-size: 50px; "><i class="fa-solid fa-truck-moving"></i></span>
                </div>
                <div class="row text-center">
                  <p>Trucks</p>
                </div>
                
              </div>
          </div>
        </div>
      </div>
    </div-->
    
    <div class="m-3 border-top border-dark"></div>

    <!--about us-->
    <div class="row mt-4 mx-2">
      <div class="col-12 col-md-6 p-3">
        <img class="img-fluid" src="../images/aboutUs_home.jpg" alt="aboutUs">
      </div>
      
      <div class="col p-3 phone">
        <h4>Who we are?</h4>
        <p class="lead">Get to know us better. We won't bore you!</p>
        <p class="py-2" style="margin-right: 80px;">GetPackGo is a platform where you will find services regarding moving household or office items to a new location. And you need not have to worry about anything except guiding us to your new place. We are aimed to ease your shifting experience by providing all the required services, from taking care of packaging your goods to safely delivering them. We also provide standard delivery services PAN India.</p>
        <a href="#" class="btn text-white my-2" style="background-color: #FC6736;">Know more</a>
      </div>
    </div>

    <!-- Footer -->
    <?php include './footer.php'; ?>
</body>
</html>