<?php 
if (!isset($_SESSION['user'])){
    header("Location: index.php?page=login");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo $car['name']; ?></title>
<link rel="stylesheet" href="assets/css/detail_product.css">
<style>
body{
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg,#eef2f7,#f8fafc);
    margin:0;
}

.container{
    width:1100px;
    margin:60px auto;
    background:white;
    padding:45px;
    border-radius:16px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
}

.car-top{
    display:flex;
    gap:60px;
    align-items:center;
}

.car-image{
    position:relative;
}

.car-image img{
    width:500px;
    border-radius:12px;
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.car-image img:hover{
    transform: scale(1.03);
}
.car-info{
    flex:1;
}

.car-info h1{
    font-size:36px;
    margin-bottom:10px;
    font-weight:600;
}
.price{
    font-size:32px;
    font-weight:bold;
    background: linear-gradient(135deg,#ef4444,#dc2626);
    -webkit-background-clip: text;
    color: transparent;
    margin-bottom:25px;
}

.spec{
    display:flex;
    justify-content:space-between;
    padding:12px 0;
    border-bottom:1px solid #f1f1f1;
    font-size:16px;
    transition: all 0.3s;
}

.spec:hover{
    background:#f9fafb;
    padding-left:10px;
    border-radius:6px;
}

.spec span:first-child{
    color:#666;
}

.description{
    margin-top:60px;
    padding-top:30px;
    border-top:1px solid #eee;
}

.description h2{
    font-size:26px;
    margin-bottom:15px;
    position:relative;
}

/* gạch chân fancy */
.description h2::after{
    content:"";
    width:60px;
    height:4px;
    background:#ef4444;
    position:absolute;
    bottom:-8px;
    left:0;
    border-radius:10px;
}

.description p{
    line-height:1.8;
    color:#444;
    font-size:16px;
}
.btn{
    display:inline-block;
    margin-top:25px;
    padding:12px 22px;
    background: linear-gradient(135deg,#ef4444,#dc2626);
    color:white;
    border-radius:8px;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

.btn:hover{
    transform: translateY(-2px);
    box-shadow:0 10px 20px rgba(239,68,68,0.3);
}
</style>
</head>

<body>
    <?php
require "config/config.php";
$id = $_GET['id'];
$sql = "SELECT * FROM cars WHERE id=$id";
$result = mysqli_query($conn,$sql);
$car = mysqli_fetch_assoc($result);
?>
<div class="container">
<div class="car-top">
<div class="car-image">
<img data-aos="fade-down-right" data-aos-delay="150" data-aos-duration="1100" src="assets/images/featuredcars/<?php echo $car['image']; ?>">
</div>
<div class="car-info">
<h1 data-aos="fade-left" data-aos-delay="150" data-aos-duration="1100"><?php echo $car['name']; ?></h1>
<p data-aos="fade-left" data-aos-delay="200" data-aos-duration="1100" class="price">$<?php echo $car['price']; ?>K</p>
<p data-aos="fade-left" data-aos-delay="250" data-aos-duration="1100"><b>Year:</b> <?php echo $car['year']; ?></p>
<p data-aos="fade-left" data-aos-delay="300" data-aos-duration="1100"><b>Seats:</b> <?php echo $car['seats']; ?></p>
<p data-aos="fade-left" data-aos-delay="350" data-aos-duration="1100"><b>Fuel:</b> <?php echo $car['fuel']; ?></p>
<p data-aos="fade-left" data-aos-delay="400" data-aos-duration="1100"><b>Engine:</b> <?php echo $car['engine']; ?></p>
<p data-aos="fade-left" data-aos-delay="450" data-aos-duration="1100"><b>Horsepower:</b> <?php echo $car['horsepower']; ?> hp</p>
<p data-aos="fade-left" data-aos-delay="500" data-aos-duration="1100"><b>Transmission:</b> <?php echo $car['transmission']; ?></p>
<p data-aos="fade-left" data-aos-delay="550" data-aos-duration="1100"><b>Mileage:</b> <?php echo $car['mileage']; ?></p>
<p data-aos="fade-left" data-aos-delay="600" data-aos-duration="1100"><b>Color:</b> <?php echo $car['color']; ?></p>
</div>
</div>
<div class="description">
<h2 data-aos="fade-right" data-aos-delay="200" data-aos-duration="1100">About this car</h2>
<p data-aos="fade-right" data-aos-delay="250" data-aos-duration="1100"><?php echo $car['description']; ?></p>
</div>
</div>
</body>
</html>