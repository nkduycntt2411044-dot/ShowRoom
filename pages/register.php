
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký | Car Showroom</title>
    <link rel="stylesheet" href="assets/css/register.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
    </style>
</head>
<body>
<div class="container">
    <div class="wrapper">
        <form action="action/register_action.php" method="post">
            <h2>Đăng Ký</h2>
            <div class="input-box">
                <input name="username" type="text" placeholder="Tên đăng nhập" required>
                <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
                <input name="email" type="email" placeholder="Email của bạn" required>
                <i class='bx bxs-envelope'></i>
            </div>
            <div class="input-box">
                <input name="password" type="password" placeholder="Mật khẩu" required>
                <i class='bx bxs-lock-alt'></i>
            </div>
            <div class="terms">
                <label>
                    <input type="checkbox" name="terms" required> Tôi đồng ý với các điều khoản
                </label>
            </div>
            <button type="submit" name="register" class="btn">Tạo Tài Khoản</button>
            <div class="login-link">
                <p>Đã có tài khoản? <a href="index.php?page=login">Đăng nhập ngay</a></p>
            </div>
        </form>
    </div>
</div>
</body>
</html>