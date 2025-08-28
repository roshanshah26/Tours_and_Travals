<?php
$con = mysqli_connect('localhost','root');

if($con){
    echo "Connection successful";
}else{
    echo"Not connected";
}

mysqli_select_db($con,'tours_and_travels');

$name =$_POST['name'];
$place =$_POST['place'];
$guest =$_POST['guest'];
$duration =$_POST['duration'];
$email =$_POST['email'];
$mobile =$_POST['mobile'];
$address =$_POST['address'];


$query = "insert into userinfo(name, place, guest, duration, email, mobile, address) 
values('$name','$place','$guest','$duration','$email','$mobile','$address')";

mysqli_query($con, $query);

header('location:index.php');

?>