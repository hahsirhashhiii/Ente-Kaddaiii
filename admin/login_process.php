<?php
session_start();
include '../connect.php'; 

if(isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.php");
    } else {
        echo "<script>alert('Incorrect Login!'); window.location.href='login.php';</script>";
    }
}
?>
