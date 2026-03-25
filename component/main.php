<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       
    </style>
</head>
<body>
    <?php

$page = isset($_GET['page']) ? $_GET['page'] : "home";

switch($page){

case "about":
    require_once "pages/about.php";
    break;

case "contact":
    require_once "pages/contact.php";
    break;

case "product":
    require_once "pages/product.php";
    break;

case "login":
    require_once "pages/login.php";
    break;
    
case "logout":
    require_once "action/logout.php";
    break;

case "register":
    require_once "pages/register.php";
    break;
case "detail_product":
    require_once "pages/detail_product.php";
    break;
case "admin":
    require_once "pages/admin/admin_panel.php";
    break; 
default:
    require_once "pages/home.php";
}
?>
</body>
</html>