
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/header.css">
</head>
<body>
<nav>
<a href="index.php">Home</a>
<a href="index.php?page=about">About</a>
<?php
if(!isset($_SESSION['user'])) {
?>
<a href="index.php?page=contact">Contact</a>
<a href="index.php?page=login" class="btn-auth">Login</a>
<a href="index.php?page=register" class="btn-auth">Register</a>
<?php
}
elseif(isset($_SESSION['user']) && $_SESSION['role']=='admin') {
?>
<a href="index.php?page=product">Product</a>
<a href="index.php?page=admin" class="btn-auth">Admin Panel</a>
<a href="index.php?page=logout" class="btn-auth">Logout</a>
<?php
}
else {
?>
<a href="index.php?page=contact">Contact</a>
<a href="index.php?page=product">Product</a>
<a href="index.php?page=logout" class="btn-auth">Logout</a>
<?php
}
?>

</nav>
</body>
</html>