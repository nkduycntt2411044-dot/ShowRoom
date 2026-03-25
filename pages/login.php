
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký | Car Showroom</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="assets/css/login.css">
    <style>
         .error {
    color: #ff4d4f;
    font-size: 13px;
    margin:30px 0;

    opacity: 0;
    height: 0;
    overflow: hidden;
}
    </style>
</head>
<body>
<div class="container">
    <div class="wrapper">
        <form id="loginForm" action="action/login_action.php" method="post" novalidate>
            <h2>Đăng nhập</h2>
            <div class="input-box">
                <input id="username" name="username" type="text" placeholder="Tên đăng nhập" required>
                <i class='bx bxs-user'></i>
                <span class="error" id="userError"></span>
            </div>

            <div class="input-box">
                <input id="password" name="password" type="password" placeholder="Mật khẩu" required>
                <i class='bx bxs-lock-alt'></i>
                <span class="error" id="passError"></span>
            </div>

            <div class="terms">
                <label>
                    <input id="terms" type="checkbox" name="terms" required> Tôi đồng ý với các điều khoản
                </label>
                <span class="error" id="termsError"></span>
            </div>

            <button type="submit" name="login" class="btn">Đăng nhập</button>
        </form>
    </div>
</div>
<script src="assets/login.js"></script>
</body>
</html>