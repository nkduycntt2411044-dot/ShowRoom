<?php
require_once "../config/config.php";
$id = $_GET['id'];
$sql = "UPDATE users SET role='admin' WHERE id=$id";

mysqli_query($conn,$sql);

header("Location: ../index.php?page=admin&admin_page=users");

?>