<?php 
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("location:login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$username = $_GET['username'];
$name = $_GET['name'];
$email = $_GET['email'];
$password = $_GET['password'];
$birth_date = $_GET['birth_date'];

$sql = "UPDATE user SET 
        username = '$username',
        name = '$name',
        email = '$email',
        password = '$password',
        birth_date = '$birth_date'
        WHERE id_user = '$id_user'";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:profil.php?edit=sukses");
    exit;
} else{
    header("location:profil.php?edit=gagal");
    exit;
}
?>