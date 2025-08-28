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
        <a class="nav-link" href="#">Book Trip</a>
    
   
    </ul>
    
  </div>
</nav>
    
<!-- nav bar code ended  -->

<!-- form started  -->
<div class= "py-4">
        <h2 class="text-center">BOOK YOUR TRIP :)</h2>
    </div>


<div class="w-50 m-auto">
    <form action="dbcode.php" method="post">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Place Want to Visit</label>
            <input type="text" name="place" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Number of Guest</label>
            <input type="text" name="guest" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Trip Duration</label>
            <input type="text" name="duration" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Mobile No.</label>
            <input type="text" name="mobile" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Comments</label>
            <textarea class="form-control" name="comment"></textarea>
        </div>
        <button type="submit" class= "btn btn-success">Submit </button>
    </form>

</div>
<div class= "py-2">
</div>
<!-- form ended  -->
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