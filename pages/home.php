<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/home.css">
    <style>
    .testimonial-section {
    text-align: center;
    padding: 60px 0;
    background: #f9f9f9;
}

.sub-title {
    font-size: 12px;
    letter-spacing: 2px;
    color: #888;
    margin-bottom: 10px;
}

.testimonial-section h3 {
    font-size: 28px;
    margin-bottom: 40px;
    color: #333;
}
.reviews {
    display: flex;
    justify-content: center;
    gap: 25px;
}
.card {
    width: 300px;
    background: #fff;
    padding: 25px 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    text-align: center;
}
.quote {
    font-size: 40px;
    color: #ddd;
    margin-bottom: 10px;
}
.content {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
    margin-bottom: 20px;
}

.user img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    margin-bottom: 8px;
}

.user h4 {
    font-size: 14px;
    margin-bottom: 3px;
    color: #333;
}

.user span {
    font-size: 12px;
    color: #999;
}


.review-form {
    width: 60%;
    margin: 50px auto;
    text-align: center;
}

.review-form h3 {
    margin-bottom: 15px;
    color: #333;
}

.review-form textarea {
    width: 100%;
    height: 120px;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    resize: none;
    margin-bottom: 15px;
}

.review-form button {
    padding: 10px 25px;
    background: black;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.review-form button:hover {
    background: #333;
}

    </style>
</head>
<body>
    
    <div class='container'>
        <div class='all'>
            <section class='hero'>
                <h1 data-aos="fade-right" data-aos-delay="200" data-aos-duration="1100">The Best Platform <br>for Car Rental</h1>
                <p data-aos="fade-up-right" data-aos-delay="250" data-aos-duration="1100">
                    Explore the world with comfort and style. Discover a wide range of premium cars from top brands, 
                    carefully selected to deliver performance, elegance, and an unforgettable driving experience.
                </p>
                <?php if(isset($_SESSION['user'])) { ?>
                      <a data-aos="fade-up-right" data-aos-delay="300" data-aos-duration="1100"
                      href="index.php?page=product" class="btn">Explore Cars</a>
                <?php } else { ?>
                      <a data-aos="fade-up-right" data-aos-delay="300" data-aos-duration="1100"
                      href="index.php?page=login" class="btn">Explore Cars</a>
<?php } ?>
            </section>
        </div>     
        
        <div data-aos="fade-down-left" data-aos-delay="300" data-aos-duration="5000" class='images-car'>
            <img  id='carImage' src="assets/images/carprimary1.png" alt="car1">
        </div>
        <script src="assets/js.js"></script>
    </div>

<h2 data-aos="fade-right" data-aos-delay="200" data-aos-duration="1000" class='logotitle'>Rent by Brands</h2>
 <div class='brand-container'>
       <div data-aos="fade-left" data-aos-delay="200" data-aos-duration="1100"class='brand-box'> 
         <div class='img-box'>
         <img src="assets/images/logo/BMWlogo.png" alt="BMW">
         </div>
         <p>BMW</p>
       </div>
       <div data-aos="fade-left" data-aos-delay="200" data-aos-duration="1200"class='brand-box'> 
         <div class='img-box'>
         <img src="assets/images/logo/Tesla.png" alt="BMW">
         </div>
         <p>Tesla</p>
       </div>
        <div data-aos="fade-left" data-aos-delay="200" data-aos-duration="1300"class='brand-box'> 
         <div class='img-box'>
         <img src="assets/images/logo/ford.png" alt="BMW">
         </div>
         <p>Ford</p>
         </div> 
        <div data-aos="fade-left" data-aos-delay="200" data-aos-duration="1400"class='brand-box'> 
         <div class='img-box'>
         <img src="assets/images/logo/Mecedes.png" alt="BMW">
         </div>
         <p>Mecedes-Benz</p>
         </div> 
        <div data-aos="fade-left" data-aos-delay="200" data-aos-duration="1500"class='brand-box'> 
         <div class='img-box'>
         <img src="assets/images/logo/toyota.png" alt="BMW">
         </div>
         <p>Toyota</p>
       </div> 
        <div data-aos="fade-left" data-aos-delay="200" data-aos-duration="1600"class='brand-box'> 
         <div class='img-box'>
         <img src="assets/images/logo/Audi.png" alt="BMW">
         </div>
         <p>Audi</p>
        </div>
       
 </div>

<!-- Xe mới -->
 <?php 
$sql="SELECT * FROM cars WHERE featured=1";
$result=mysqli_query($conn,$sql);
?>
<section class="featurecar">
<h2 data-aos="fade-right" data-aos-delay="200" data-aos-duration="1200" class="title">
Featured Cars
</h2>
<div class="car-container">
<?php while($row=mysqli_fetch_assoc($result)) { ?>
<div data-aos="fade-left" data-aos-delay="200" data-aos-duration="1200" class="car-card">
    <img src="assets/images/featuredcars/<?php echo $row['image']; ?>" alt="">
    <h3><?php echo $row['name']; ?></h3>
    <p class="year"><?php echo $row['year']; ?></p>
    <div class="info">
        <span><?php echo $row['seats']; ?> People</span>
        <span><?php echo $row['fuel']; ?></span>
    </div>
    <span class="price">$<?php echo $row['price']; ?></span>
    <a id="view-btn"href="index.php?page=detail_product&id=<?php echo $row['id']; ?>">
        View details
    </a>
</div>
<?php } ?>
</div>
</section>

<!-- Đánh giá của khách hàng -->
 <?php
$sql = "SELECT r.*, u.username 
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        ORDER BY r.created_at DESC
        LIMIT 3";
$result = mysqli_query($conn, $sql);
?>

<div class="testimonial-section">
    <p class="sub-title">OUR TESTIMONIALS</p>
    <h3>Here's what just some of our clients have said</h3>
    <div class="reviews">
    <?php if ($result && mysqli_num_rows($result)) { 
        while ($r = mysqli_fetch_assoc($result)) { ?>
        <div class="card">
            <div class="quote">“</div>
            <p class="content">
                <?php echo $r['comment']; ?>
            </p>
            <div class="user">
                <img src="https://i.pravatar.cc/50" alt="">
                <h4><?php echo $r['username']; ?></h4>
                <span><?php echo date("d/m/Y", strtotime($r['created_at'])); ?></span>
            </div>
        </div>
    <?php } } else { ?>
        <p>Chưa có review</p>
    <?php } ?>
    </div>
</div>



<div class="review-form">
    <h3>Viết đánh giá của bạn</h3>
    <form action="action/add_review_action.php" method="POST">
        <textarea name="comment" placeholder="Chia sẻ đánh giá của bạn về ShowRoom của chúng tôi......" require></textarea>
        <button type="summit">Gửi đánh giá</button>
    </form>
</div>

<!-- Chân trang -->
    <footer>
        <div class="footer-container">
            <div class="footer-box">
                <h3>ShowRoom Car</h3>
                <p>
                    We provide the best platform to explore and rent luxury cars.  
                    Experience comfort, style, and performance with our premium vehicles.
                </p>
            </div>

            <div class="footer-box">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="index.php?page=about">About</a>
                <a href="index.php?page=contact">Contact</a>
                <a href="index.php?page=product">Products</a>
            </div>

            <div class="footer-box">
                <h3>Contact</h3>
                <p>Email: showroomcar@gmail.com</p>
                <p>Phone: 0123 456 789</p>
                <p>Address: Can Tho, Vietnam</p>
            </div>
        </div>

        <div class="footer-bottom">
            © 2026 ShowRoom Car | All Rights Reserved
        </div>
    </footer>
</body>
</html>