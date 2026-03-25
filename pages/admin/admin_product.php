<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="assets/css/admin_product.css">
    <style>
    </style>
</head>
<body>
<?php
require_once("config/config.php");
require_once("functions/car_functions.php");
$year = $_GET['year'] ?? "";
$seats = $_GET['seats'] ?? "";
$price = $_GET['price'] ?? "";
if($year||$seats||$price) {
    $car=filterCars($conn,$year,$seats,$price);
}
else {
    $car=getAllCars($conn);
}
?>
<form class="filter-form" action="index.php">
<input type="hidden" name="page" value="product">
<select name="year" id="">
    <option value="">Year</option>
    <?php 
    $year=getYears($conn);
    while($row=mysqli_fetch_assoc($year)) {?>
    <option value="<?php echo $row['year']; ?>">
        <?php echo $row['year']; ?></option>
        <?php } ?>
</select>
<select name="seats" id="">
    <option value="">Seats</option>
    <?php 
    $seat=getSeats($conn);
    while($row=mysqli_fetch_assoc($seat)) {?>
    <option value="<?php echo $row['seats']; ?>">
        <?php echo $row['seats']; ?></option>
        <?php } ?>
</select>
<input type="number" name='price' placeholder="Price">
<button type='summit'>Search</button>
</form>


<div class="car-container">
<?php while($row=mysqli_fetch_assoc($car))  {?>
<div class="car-card">
    <div class="car-card-img">
    <img src="assets/images/featuredcars/<?php echo $row['image']; ?>" alt="">
    </div>
    <h3><?php echo $row['name'];?></h3>
    <p class="year"><?php echo $row['year'] ?></p>
    <div class="info">                                                                                                                                                                                                                                                          
       <span><?php echo $row['seats']; ?> People</span>
       <span><?php echo $row['fuel']; ?></span>
    </div>
        <span class="price"> $<?php echo $row['price']; ?></span>
        <a id="view-btn" href="index.php?page=detail_product&id=<?php echo $row['id']; ?>">View details</a>
</div>
<?php } ?>
</body>
</html>