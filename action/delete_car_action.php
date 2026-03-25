<?php 
require_once "../config/config.php";
$id=$_GET['id'];

$sql ="SELECT image FROM cars WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$image= $row['image'];
$path="../assets/images/featuredcars/". $image;

if(file_exists($path)){
    unlink($path);
}

$sql="DELETE FROM cars WHERE id=$id";
mysqli_query($conn,$sql);
header("Location: ../index.php?page=admin&admin_page=cars");

?>