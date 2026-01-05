<?php
session_start();
include "koneksi.php";

$id_user = $_SESSION['id_user'];
$sql = "SELECT * FROM user WHERE id_user = '$id_user'";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card{
            background: white;
            padding: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 400px;
            border-radius: 20px;
        }
        h3{
            text-align: center;
            color: #333;
            margin-bottom: 30px;

        }
        label{
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-size: 14px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="date"]{
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        input[type="date"]{
            font-family: Arial, sans-serif;
        }
        input[type="submit"]{
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover{
            background: #0056b3;
        }
        .form-footer{
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .form-footer p{
            color: #666;
            margin: 0;
        }
        a{
            color: #007bff;
            text-decoration: none;
        }
        a:hover{
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <h3>Profil Saya</h3>
        <?php while($user=mysqli_fetch_assoc($query)) {?>
            <form action="" method="get">
                <!-- <h2><?= $user['username'] ?></h2> -->
                <div class="info-user">
                    <p><span>Nama: </span><?= $user['name'] ?></p>
                    <p><span>Email: </span><?= $user['email'] ?></p>
                    <p><span>Password: </span><?= $user['password'] ?></p>
                    <p><span>Tanggal Lahir: </span><?= $user['birth_date'] ?></p>
                </div>
                <button class="btn-edit"><a href="edit_profil.php">Edit</a></button>
                <button><a href="index.php">Kembali</a></button>
            </form>
        <?php } ?>
    </div>
</body>
</html>