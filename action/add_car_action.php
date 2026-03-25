<?php 
require_once "../config/config.php";
$name = $_POST['name'];
$year = $_POST['year'];
$seats = $_POST['seats'];
$fuel = $_POST['fuel'];
$price = $_POST['price'];
$engine = $_POST['engine'];
$horsepower = $_POST['horsepower'];
$transmission = $_POST['transmission'];
$mileage = $_POST['mileage'];
$color = $_POST['color'];
$featured = $_POST['featured'];
$description = $_POST['description'];

$imageName=$_FILES['image']['name'];
$tmpName=$_FILES['image']['tmp_name'];

$newImageName = time() . "_" .$imageName;

$uploadPath = "../assets/images/featuredcars/" .$newImageName;

move_uploaded_file($tmpName,$uploadPath);

$sql = "INSERT INTO cars
(name,year,seats,fuel,price,image,featured,engine,horsepower,transmission,mileage,color,description)
VALUES
('$name','$year','$seats','$fuel','$price','$newImageName','$featured','$engine','$horsepower','$transmission','$mileage','$color','$description')";

mysqli_query($conn,$sql);

header("Location: ../index.php?page=admin&admin_page=add_car");

?>