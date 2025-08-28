<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
 
</head>
<body>
    <!-- nav bar code started -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">TOURS & TRAVELS</a> <!--LOGO-->
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav m-auto">
      <li class="nav-item active">
        <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Services</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="about.php">About</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="form.php">Book Trip</a>
      </li>
    </ul>
    <!-- <form class="form-inline my-2 my-lg-0">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
    </form> -->
  </div>
</nav>
    
<!-- nav bar code ended  -->

<!-- carousel part started  -->
<div id="demo" class="carousel slide" data-ride="carousel">

  <!-- Indicators -->
  <ul class="carousel-indicators">
    <li data-target="#demo" data-slide-to="0" class="active"></li>
    <li data-target="#demo" data-slide-to="1"></li>
    <li data-target="#demo" data-slide-to="2"></li>
  </ul>
  
  <!-- The slideshow -->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="image/ab1.jpg" alt="Los Angeles" width="1100" height="500">
      <div class="carousel-caption">
        <h3>Muktinath Temple</h3>
        <p>It is consider as a heven of Nepal.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="image/ab2.jpg" alt="Chicago" width="1100" height="500">
      <div class="carousel-caption">
        <h3>Ghandruk Village</h3>
        <p>It is one of the oldest Village of  Nepal.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="image/ab3.jpg" alt="New York" width="1100" height="500">
      <div class="carousel-caption">
        <h3>Mustang</h3>
        <p>It is consider as a heven of Nepal.</p>
      </div>
    </div>
  </div>
  
  <!-- Left and right controls -->
  <a class="carousel-control-prev" href="#demo" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>
  <a class="carousel-control-next" href="#demo" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>
</div>

<!-- carousel part ended  -->




<!-- services section start  -->
<section class= "my-4">
    <div class= "py-4">
        <h2 class="text-center"> SERVICES</h2>
    </div>
<div class ="container-fluid">
  <div class="row">
    <div class="col-lg-2 col-md-2 col-6">
      <img src="image/abc1.png" class="img-fluid pb-3">
      <h4 class="carousel-caption"> Treaking</h4>
    </div>
    <div class="col-lg-2 col-md-2 col-6">
      <img src="image/abc2.jpg" class="img-fluid pb-3">
      <h4 class="carousel-caption"> Paraglading</h4>
    </div>
    <div class="col-lg-2 col-md-2 col-6">
      <img src="image/abc3.jpg" class="img-fluid pb-3">
      <h4 class="carousel-caption"> Campfire</h4>
    </div>
    <div class="col-lg-2 col-md-2 col-6">
      <img src="image/abc4.jpg" class="img-fluid pb-3">
      <h4 class="carousel-caption"> Bungee Jumping</h4>
    </div>
    <div class="col-lg-2 col-md-2 col-6">
      <img src="image/abc5.jpg" class="img-fluid pb-3">
      <h4 class="carousel-caption"> Off Roading</h4>
    </div>
    <div class="col-lg-2 col-md-2 col-6">
      <img src="image/abc6.jpg" class="img-fluid pb-3">
      <h4 class="carousel-caption"> Rafting</h4>
    </div>
    
  </div>

</div>

</section>
<!-- services section start  -->


<!-- TOP DESTINATIONS  STARTED -->
<section class= "my-5">
    <div class= "py-5">
        <h2 class="text-center"> TOP DESTINATIONS</h2>
    </div>

    <div class="row container-fluid" >
        <div class="col-lg-4 col-md-4 col-12">
            <div class="card">
            <img class="card-img-top" src="image/ab1.jpg" alt="Card image" >
            <div class="card-body">
                <h4 class="card-title">MUKTINATH TEMPLE</h4>
                <p class="card-text">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ea consequatur mollitia nihil aut! Quo, minus.</p>
                <a href="form.php" class="btn btn-primary">Book Now</a>
             </div>
            </div>

        </div>
        <div class="col-lg-4 col-md-4 col-12">
            <div class="card">
            <img class="card-img-top" src="image/ab3.jpg" alt="Card image" >
            <div class="card-body">
                <h4 class="card-title">GHANDRUK GAU</h4>
                <p class="card-text">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ea consequatur mollitia nihil aut! Quo, minus.</p>
                <a href="form.php" class="btn btn-primary">Book Now</a>
             </div>
            </div>

        </div>
        <div class="col-lg-4 col-md-4 col-12">
            <div class="card">
            <img class="card-img-top" src="image/ab2.jpg" alt="Card image" >
            <div class="card-body">
                <h4 class="card-title">GHANDRUK GAU</h4>
                <p class="card-text">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ea consequatur mollitia nihil aut! Quo, minus.</p>
                <a href="form.php" class="btn btn-primary">Book Now</a>
             </div>
            </div>

        </div>
        <div class="col-lg-4 col-md-4 col-12">
            <div class="card">
            <img class="card-img-top" src="image/ab1.jpg" alt="Card image" >
            <div class="card-body">
                <h4 class="card-title">MUKTINATH TEMPLE</h4>
                <p class="card-text">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ea consequatur mollitia nihil aut! Quo, minus.</p>
                <a href="form.php" class="btn btn-primary">Book Now</a>
             </div>
            </div>

        </div>
        <div class="col-lg-4 col-md-4 col-12">
            <div class="card">
            <img class="card-img-top" src="image/ab3.jpg" alt="Card image" >
            <div class="card-body">
                <h4 class="card-title">GHANDRUK GAU</h4>
                <p class="card-text">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ea consequatur mollitia nihil aut! Quo, minus.</p>
                <a href="form.php" class="btn btn-primary">Book Now</a>
             </div>
            </div>

        </div>
        <div class="col-lg-4 col-md-4 col-12">
            <div class="card">
            <img class="card-img-top" src="image/ab2.jpg" alt="Card image" >
            <div class="card-body" class="img-fluid pb-4">
                <h4 class="card-title">GHANDRUK GAU</h4>
                <p class="card-text">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ea consequatur mollitia nihil aut! Quo, minus.</p>
                <a href="form.php" class="btn btn-primary">Book Now</a>
             </div>
            </div>

        </div>
    </div>
</section>

<!-- top destioation section ended -->

 <!-- about us section started -->
<section class= "my-5">
    <div class= "py-5">
        <h2 class="text-center"> ABOUT US</h2>
    </div>
    
    <div class="container-fluid">
        <div class="row">
        <div class ="col-lg-6 col-md-6 col-12">
        <img src="image/ab.jpg" class ="img-fluid aboutimg">
    </div>
    <div class ="col-lg-6 col-md-6 col-12">
       <h2 class="display-3"> Hello! I am a student</h2>
       <p class="py-5"> Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aut neque eaque nostrum, id sed atque enim quod placeat. Numquam voluptates non aperiam eligendi perspiciatis aut totam eos amet commodi accusantium nihil neque, nostrum, molestiae earum minima nobis explicabo temporibus adipisci iusto, officia odio. Itaque beatae asperiores facere nulla placeat error?</p>
       <a href="about.php" class="btn btn-success"> Explore more</a>
    </div>
    </div>
    </div>
</section>

<!-- about us section ended -->

<!-- footer section started  -->
<footer>
    <p class="p-3 bg-dark text-white text-center">@ Dcom students Adarsh college <br> 9871542554; 985552225 <br>
    abc123@gmail.com
</p>
    
 </footer>

<!-- footer section ended -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>