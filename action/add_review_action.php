<?php 
require_once "../config/config.php";
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Ban can dang nhap");
}
$user_id=$_SESSION['user_id'];
$comment =$_POST['comment'];


if ($comment==""){
    die("khong duoc de trong");
}
$sql = "INSERT INTO reviews (user_id, comment, created_at) 
        VALUES ('$user_id', '$comment', NOW())";
mysqli_query($conn, $sql);
header("Location: ../index.php");
exit;
?>