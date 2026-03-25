<?php 
session_start();
require_once "../config/config.php";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql="SELECT *FROM users WHERE username='$username'";
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0) {
        $row=mysqli_fetch_assoc($result);
        if(password_verify($password,$row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user']=$row['username'];
            $_SESSION['role']=$row['role'];
            header("Location: ../index.php");
            exit();
        }
        else {
            echo "Sai mật khẩu";
        }
    }
    else {
        echo "Tài khoản không tồn tại";
    }
}
?>