<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
    <h3>Daftar Pengguna Baru</h3>
    <form action="proses_register.php" method="get">
        <label for="name">Nama lengkap</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>

        <label for="username">Username</label>
        <input type="text" name="username" id="username" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <label for="birth_date">Tanggal Lahir</label> 
        <input type="date" name="birth_date" id="birth_date" required>

        <input type="submit" value="Register">  
        <div class="form-footer">
            <p>Sudah punya akun?<a href="login.php"> Login disini</a></p>
        </div>
    </form>
    </div>
</body>
</html>