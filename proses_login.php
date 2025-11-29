<?php
session_start();


include "koneksi.php";

$username = $_POST ['username'];
$password = $_POST ['password'];

$sql = "SELECT * FROM user WHERE username ='$username' AND password=md5('$password')";
$query = mysqli_query($koneksi,$sql);

if(mysqli_num_rows($query) > 0) {
    echo
    "<script> alert('berhasil login')
    window.location='index.php';
    </script>";
    $_SESSION['login']=$username;
} else {
    echo
    "<script> alert('gagal login')
    window.location='login.php';
    </script>";
}
?>