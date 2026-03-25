<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="assets/css/contact.css">
</head>
<body>
    <div class="content">
            <section class="contact-form">
                <h1>Contact Us</h1>
                <p class="description">feel free to contact us and we will get back to you as soon as we can.</p>
                
                <form class="form" action="action/contact_action.php" method="POST">
                      <input type="text" name="name" placeholder="name" required>
                      <input type="email" name="email" placeholder="email address" required>
                      <input name="message" placeholder="tell us all about it" required></input>
                     <button type="submit" class="btn-send">send</button>

</form>
            </section>
            
            <section class="contact-info">
                <div class="info-block">
                    <h3>opening hours</h3>
                    <p>Monday — Friday<br>9am — 5pm</p>
                    <p>Weekend<br>Closed</p>
                </div>

                <div class="info-block">
                    <h3>address</h3>
                    <p>Hem 9,Pham Ngoc Hung,Vo van Kiet<br>Quan Ninh Kieu,Thanh Pho Can Tho<br>VietNam</p>
                </div>

                <div class="info-block">
                    <h3>support</h3>
                    <p>duycfm93979@gmail.com<br>0769-391-104</p>
                </div>
            </section>
        </div>
</body>
</html>