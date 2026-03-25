<?php
session_start();
require_once "../config/config.php";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username,email,password,role) 
            VALUES ('$username','$email','$hashPassword','user')";
    if($conn->query($sql) === TRUE){
        $user_id = $conn->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user'] = $username;
        $_SESSION['role'] = 'user';

        header("Location: ../index.php");
        exit();
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>