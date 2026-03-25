<?php 
$admin_page=isset($_GET['admin_page'])?$_GET['admin_page']:"dashboard";
?>
<div class="admin-container">
    <?php require_once "sidebar.php";?>
    <div class="admin-content">
        <?php 
        switch($admin_page) {
            case "dashboard":
                require_once "dashboard.php";
                break;
            case "cars":
                require_once "cars.php";
                break;
            case "users":
               require_once "users.php";
                break;
            case "messages":
               require_once "messages.php";
                break;

            case "reviews":
               require_once "reviews.php";
                break;
            case "admin_product":
               require_once "admin_product.php";
               break;
            case "add_car":
               require_once "add_car.php";
               break;
            default:
               require_once "dashboard.php";

}
?>
    </div>
</div>
