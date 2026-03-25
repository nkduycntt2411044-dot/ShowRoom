<?php 
require_once "../config/config.php";

$id = $_GET['id'];

$sql = "DELETE FROM reviews WHERE id = $id";

mysqli_query($conn, $sql);

header("Location: ../index.php?page=admin&admin_page=reviews");
?>