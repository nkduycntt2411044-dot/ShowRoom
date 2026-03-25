<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
<?php
require_once "config/config.php";

$totalCars    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM cars"))[0];
$totalUsers   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$totalReviews = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM reviews"))[0];
$cars = mysqli_query($conn, "
    SELECT name, price, image 
    FROM cars
    ORDER BY id DESC
    LIMIT 6
");
?>
<div class="dashboard">
    <h2 class="dashboard-title">Overview</h2>
    <div class="cards">
        <div class="card">
            <p>Cars</p>
            <h3><?php echo $totalCars; ?></h3>
            <small>Total cars in system</small>
        </div>
        <div class="card">
            <p>Users</p>
            <h3><?php echo $totalUsers; ?></h3>
            <small>Registered users</small>
        </div>
        <div class="card">
            <p>Reviews</p>
            <h3><?php echo $totalReviews; ?></h3>
            <small>Customer feedback</small>
        </div>
    </div>
</div>


<!-- Chart -->
<div class=dashboard-row>
    <div class="chart-box">
        <div class="chart-header">
            <h3>Sale Analytics</h3>
            <span>This week</span>
        </div>
        <canvas id="chart"></canvas>
    </div>
<div class="right-box">
<div class="popular-box">
    <h3>Most Popular Cars</h3>
    <?php while($row = mysqli_fetch_assoc($cars)) { ?>
        <div class="car-item">
            <img src="assets/images/featuredcars/<?php echo $row['image']; ?>" alt="">
            <div class="car-info">
               <a class=car-name href=""><?php echo $row['name'] ;?></a>
                <small>$<?php echo $row['price']; ?></small>
            </div>
        </div>
    <?php } ?>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
window.onload = function() {
    const ctx = document.getElementById('chart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Tue','Wed','Thu','Fri','Sat','Sun','Mon'],
            datasets: [{
               data: [200, 150, 180, 210, 260, 230, 250],
                borderColor: '#ea3737',
                backgroundColor: '#e29f9f',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointRadius: 0
            }]
        },
        options: {
            plugins: {
                legend: { display: false }
            }
        }
    });
}
</script>
</body>
</html>