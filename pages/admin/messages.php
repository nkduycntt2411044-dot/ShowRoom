<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
    font-family: Arial;
    background: #f4f6f9;
    margin: 0;
}

.container {
    width: 900px;
}

h1 {
    margin-bottom: 30px;
}

.message-card {
    background: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.message-card h3 {
    margin: 0;
}

.email {
    color: gray;
    font-size: 14px;
}

.content {
    margin: 15px 0;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.time {
    font-size: 12px;
    color: #888;
}
.toggle-btn {
    border: none;
    background: none;
    color: #007bff;
    cursor: pointer;
    margin-left: 5px;
}

    </style>
</head>
<body>
    <?php require_once('config/config.php');
    $sql='SELECT * FROM contacts ORDER BY id DESC';
    $result = mysqli_query($conn,$sql);
    ?>
    <div class="container">
    <h1>📩 User Messages</h1>
    <div class="message-list">
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            
            <div class="message-card">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                
                <p class="email"><?php echo htmlspecialchars($row['email']); ?></p>
                
               <?php
               $fullMessage = $row['message'];
               $shortMessage = mb_substr($fullMessage, 0, 120);
               $isLong = mb_strlen($fullMessage) > 120;
               ?>

<p class="content">
    <span class="short-text">
        <?php echo nl2br(htmlspecialchars($shortMessage)); ?>
    </span>

    <span class="full-text" style="display:none;">
        <?php echo nl2br(htmlspecialchars($fullMessage)); ?>
    </span>

    <?php if($isLong) { ?>
        <button class="toggle-btn">xem thêm</button>
    <?php } ?>
</p>

            </div>

        <?php } ?>
    </div>
</div>
<script>
document.querySelectorAll('.toggle-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const parent = this.parentElement;
        const shortText = parent.querySelector('.short-text');
        const fullText = parent.querySelector('.full-text');

        if (fullText.style.display === 'none') {
            fullText.style.display = 'inline';
            shortText.style.display = 'none';
            this.innerText = 'thu gọn';
        } else {
            fullText.style.display = 'none';
            shortText.style.display = 'inline';
            this.innerText = 'xem thêm';
        }
    });
});
</script>
</body>
</html>